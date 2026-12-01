<?php

namespace App\Services;

use App\Models\Task;
use App\Models\TaskComment;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Tasks in the client portal: the client sees the tasks of its own projects that the manager has shown,
 * and talks about them in comments. Staff decide per task (shown / hidden) and per comment (for the client / internal).
 */
class ClientTaskService
{
    public function __construct(private readonly AuditLogger $audit) {}

    /** False until the database has the client-portal task columns (the SQL / migration is not run yet). */
    public static function ready(): bool
    {
        return TimesheetService::hasColumn('tasks', 'visible_to_client') && TimesheetService::hasColumn('task_comments', 'visible_to_client');
    }

    /** The tasks a client login may see: its own projects, shown to the client. */
    public function tasksFor(User $client): Builder
    {
        abort_unless($client->client_id, 403);
        if (! self::ready()) return Task::query()->whereRaw('1 = 0');

        return Task::query()->where('visible_to_client', true)
            ->whereHas('project', fn ($q) => $q->where('client_id', $client->client_id));
    }

    public function findFor(User $client, int $taskId): Task
    {
        return $this->tasksFor($client)->findOrFail($taskId);
    }

    /** Comments the client may read on a task: top level, oldest first, each with its replies. */
    public function clientThread(Task $task)
    {
        if (! self::ready()) return collect();

        return TaskComment::with(['author', 'replies' => fn ($q) => $q->where('visible_to_client', true)->with('author')])
            ->where('task_id', $task->id)->whereNull('parent_id')->where('visible_to_client', true)->oldest('id')->get();
    }

    /** Shows a task to the client (or hides it again). Only tasks of a project that belongs to a client. */
    public function setVisible(Task $task, bool $visible, User $actor): void
    {
        if (! self::ready()) throw ValidationException::withMessages(['task' => 'The database is not updated yet for client tasks.']);
        $task->loadMissing('project');
        if ($visible && ! $task->project?->client_id) throw ValidationException::withMessages(['task' => 'This task\'s project has no client, so there is nobody to show it to.']);
        $task->update(['visible_to_client' => $visible]);
        $task->increment('server_version');
        $this->audit->record($visible ? 'task.shown_to_client' : 'task.hidden_from_client', $task, []);
    }

    /** A client-portal login comments on (or replies in) one of its tasks; the team is told. */
    public function clientComment(Task $task, User $client, string $body, ?int $parentId = null): TaskComment
    {
        $this->findFor($client, $task->id); // only its own, shown tasks
        $parent = $parentId ? TaskComment::where('task_id', $task->id)->where('visible_to_client', true)->findOrFail($parentId) : null;
        $comment = $this->store($task, $client, $body, true, $parent);

        $task->loadMissing(['assignee.user', 'assignee.manager.user', 'project.manager.user']);
        $text = "{$client->name} (client) ".($parent ? 'replied' : 'commented')." on \"{$task->title}\": ".Str::limit($comment->body, 80);
        Notifier::send($task->assignee?->user, 'TaskComment', $task->id, $text, route('work.my-tasks', ['task' => $task->id], false), $client->id);
        Notifier::send([User::find($task->created_by), $task->assignee?->manager?->user, $task->project?->manager?->user], 'TaskComment', $task->id, $text,
            route('work.tasks', ['task' => $task->id], false), $client->id);

        return $comment;
    }

    /**
     * A staff comment (or reply). Internal unless marked for the client; a reply to a client comment is for the client.
     * The client's logins are told about comments they can read.
     */
    public function staffComment(Task $task, User $author, string $body, bool $forClient, ?int $parentId = null): TaskComment
    {
        $parent = $parentId ? TaskComment::where('task_id', $task->id)->findOrFail($parentId) : null;
        if ($parent && $parent->visible_to_client) $forClient = true;
        if ($parent && ! $parent->visible_to_client && $forClient) throw ValidationException::withMessages(['comment' => 'This is a reply to an internal comment, so it stays internal.']);
        $task->loadMissing('project');
        if ($forClient && ! $task->project?->client_id) $forClient = false; // no client to show it to
        $comment = $this->store($task, $author, $body, $forClient, $parent);

        if ($forClient && $task->visible_to_client) {
            $clients = User::where('client_id', $task->project->client_id)->where('is_active', true)->get();
            Notifier::send($clients, 'TaskComment', $task->id, "{$author->name} ".($parent ? 'replied' : 'commented')." on \"{$task->title}\": ".Str::limit($comment->body, 80),
                route('client.tasks', ['task' => $task->id], false), $author->id);
        }

        return $comment;
    }

    /** The author changes the text of their own comment. */
    public function editComment(TaskComment $comment, User $actor, string $body): TaskComment
    {
        if ($comment->user_id !== $actor->id) abort(403);
        $body = trim($body);
        if ($body === '') throw ValidationException::withMessages(['editBody' => 'A comment cannot be empty.']);
        if (mb_strlen($body) > 4000) throw ValidationException::withMessages(['editBody' => 'A comment can be up to 4000 characters.']);
        $comment->update(['body' => $body]);
        $this->audit->record('task.comment_edited', $comment->task, ['comment_id' => $comment->id]);

        return $comment;
    }

    /** The author deletes their own comment (a comment's replies go with it). */
    public function deleteComment(TaskComment $comment, User $actor): void
    {
        if ($comment->user_id !== $actor->id) abort(403);
        $task = $comment->task;
        if (self::ready()) TaskComment::where('parent_id', $comment->id)->delete();
        $comment->delete();
        $this->audit->record('task.comment_deleted', $task, ['comment_id' => $comment->id]);
    }

    private function store(Task $task, User $author, string $body, bool $forClient, ?TaskComment $parent): TaskComment
    {
        $body = trim($body);
        if ($body === '') throw ValidationException::withMessages(['comment' => 'Write a comment.']);
        if (mb_strlen($body) > 4000) throw ValidationException::withMessages(['comment' => 'A comment can be up to 4000 characters.']);
        $data = ['user_id' => $author->id, 'body' => $body];
        if (self::ready()) $data += ['visible_to_client' => $forClient, 'parent_id' => $parent ? ($parent->parent_id ?: $parent->id) : null];
        $comment = $task->comments()->create($data);
        $this->audit->record('task.commented', $task, ['comment_id' => $comment->id, 'for_client' => $forClient]);

        return $comment;
    }
}
