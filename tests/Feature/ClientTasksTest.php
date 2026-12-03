<?php

namespace Tests\Feature;

use App\Models\AttendanceEmployee;
use App\Models\BillingCustomer;
use App\Models\Client;
use App\Models\Project;
use App\Models\Task;
use App\Models\TaskComment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Livewire\Livewire;
use Tests\TestCase;

/** Client portal tasks: shown tasks only, board / list, discussion with replies, internal comments stay internal. */
class ClientTasksTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $clientUser;
    private Project $project;
    private AttendanceEmployee $dev;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        Carbon::setTestNow('2026-12-01 12:00:00');
        $this->admin = User::where('email', 'admin@example.com')->firstOrFail();
        $devUser = User::factory()->create(['email' => 'dev@example.com']);
        $devUser->assignRole('Employee');
        $this->dev = AttendanceEmployee::create(['employee_code' => 'EMP-09', 'name' => 'Khushboo Verma', 'is_active' => true, 'user_id' => $devUser->id, 'joined_at' => '2026-01-01']);
        $this->project = Project::create(['name' => 'Source India', 'status' => 'active']);
        $customer = BillingCustomer::create(['name' => 'Source India Pvt Ltd', 'billing_state' => 'Delhi', 'is_active' => true]);
        Livewire::actingAs($this->admin)->test(\App\Livewire\Work\Clients::class)
            ->call('create')->set('name', 'Source India')->set('email', 'ops@sourceindia.test')->set('billingCustomerId', $customer->id)
            ->set('projectIds', [(string) $this->project->id])->call('save')->assertHasNoErrors();
        $client = Client::where('name', 'Source India')->firstOrFail();
        Livewire::actingAs($this->admin)->test(\App\Livewire\Work\Clients::class)
            ->call('openLogin', $client->id)->set('loginEmail', 'ops@sourceindia.test')->set('loginPassword', 'ClientPass123')->call('saveLogin')->assertHasNoErrors();
        $this->clientUser = User::where('email', 'ops@sourceindia.test')->firstOrFail();
        $this->project->refresh();
    }

    private function task(string $title, array $extra = []): Task
    {
        return Task::create(array_merge(['title' => $title, 'assignee_id' => $this->dev->id, 'project_id' => $this->project->id, 'status' => 'todo', 'priority' => 'normal'], $extra));
    }

    public function test_the_client_sees_only_tasks_the_manager_has_shown_on_board_and_list(): void
    {
        $shown = $this->task('Checkout page redesign', ['status' => 'in_progress', 'due_on' => '2026-11-25']);
        $this->task('Internal refactor');
        $otherProject = Project::create(['name' => 'Someone else', 'status' => 'active']);
        Task::create(['title' => 'Other client work', 'assignee_id' => $this->dev->id, 'project_id' => $otherProject->id, 'status' => 'todo', 'priority' => 'normal', 'visible_to_client' => true]);

        Livewire::actingAs($this->admin)->test(\App\Livewire\Work\Tasks::class)
            ->call('toggleClient', $shown->id)->assertHasNoErrors();
        $this->assertTrue($shown->fresh()->visible_to_client);

        $this->actingAs($this->clientUser)->get(route('client.tasks'))->assertOk()
            ->assertSee('Checkout page redesign')->assertDontSee('Internal refactor')->assertDontSee('Other client work')
            ->assertSee('In progress')->assertSee('Due 25 Nov')->assertSee('Your projects')->assertSee('Board');
        Livewire::actingAs($this->clientUser)->test(\App\Livewire\Client\Tasks::class)->set('view', 'list')->set('due', 'overdue')
            ->assertSee('Checkout page redesign')->assertSee('6 days overdue');
        $this->actingAs($this->clientUser)->get(route('client.dashboard'))->assertOk()->assertSee('Open tasks')->assertSee('Recent activity');
    }

    public function test_the_client_filters_by_project_priority_due_and_search(): void
    {
        $second = Project::create(['name' => 'Mobile App', 'status' => 'active', 'client_id' => $this->project->client_id]);
        $this->task('Urgent login fix', ['priority' => 'urgent', 'visible_to_client' => true, 'due_on' => '2026-11-20']);
        $this->task('Footer text', ['priority' => 'low', 'visible_to_client' => true]);
        Task::create(['title' => 'Push notifications', 'assignee_id' => $this->dev->id, 'project_id' => $second->id, 'status' => 'in_progress', 'priority' => 'normal', 'visible_to_client' => true]);

        $c = Livewire::actingAs($this->clientUser)->test(\App\Livewire\Client\Tasks::class);
        $c->assertSee('Urgent login fix')->assertSee('Push notifications')->assertSee('Mobile App');
        $c->set('priority', 'urgent');
        $c->assertSee('Urgent login fix');
        $c->assertDontSee('Footer text');
        $c->assertSee('Priority: Urgent');
        $c->call('clearFilters');
        $c->assertSee('Footer text');
        $c->set('due', 'none');
        $c->assertSee('Footer text');
        $c->assertDontSee('Urgent login fix');
        $c->call('clearFilters')->set('search', 'footer');
        $c->assertSee('Footer text');
        $c->assertDontSee('Urgent login fix');
        $c->call('clearFilters')->set('project', $second->id);
        $c->assertSee('Push notifications');
        $c->assertDontSee('Footer text');
        $c->set('view', 'list')->assertSee('Push notifications');
    }

    public function test_staff_switch_the_tasks_page_between_list_and_board(): void
    {
        $this->task('Checkout page redesign', ['status' => 'in_progress', 'visible_to_client' => true]);
        $this->task('Internal refactor', ['status' => 'on_hold']);
        Livewire::actingAs($this->admin)->test(\App\Livewire\Work\Tasks::class)
            ->assertSee('Checkout page redesign')->assertDontSeeHtml('<div class="tk-board">')
            ->set('layout', 'board')->assertSeeHtml('<div class="tk-board">')->assertSee('Checkout page redesign')->assertSee('Internal refactor')
            ->assertSee('Client can see')->assertSee('Hidden from client')->assertSee('KV')
            ->set('status', 'on_hold')->assertSee('Internal refactor')->assertDontSee('Checkout page redesign');
    }

    public function test_a_card_dragged_to_another_column_changes_the_status(): void
    {
        $task = $this->task('Checkout page redesign', ['status' => 'todo']);
        $c = Livewire::actingAs($this->admin)->test(\App\Livewire\Work\Tasks::class)->set('layout', 'board');
        $c->call('moveTask', (string) $task->id, 0, 'in_progress');
        $this->assertSame('in_progress', $task->fresh()->status);
        $c->call('moveTask', (string) $task->id, 0, 'completed');
        $this->assertSame('completed', $task->fresh()->status);
        $this->assertNotNull($task->fresh()->completed_at);
        $c->call('moveTask', (string) $task->id, 0, 'on_hold');
        $this->assertSame('on_hold', $task->fresh()->status);
        $this->assertNull($task->fresh()->completed_at);
        $this->assertTrue(\App\Models\AuditLog::where('subject_id', $task->id)->where('action', 'task.reopened')->exists());

        // An employee cannot move someone else's task.
        $other = User::factory()->create();
        $other->assignRole('Employee');
        AttendanceEmployee::create(['employee_code' => 'EMP-10', 'name' => 'Other Person', 'is_active' => true, 'user_id' => $other->id, 'joined_at' => '2026-01-01']);
        Livewire::actingAs($other)->test(\App\Livewire\Work\Tasks::class, ['mine' => true])->call('moveTask', (string) $task->id, 0, 'todo')->assertNotFound();
        $this->assertSame('on_hold', $task->fresh()->status);
    }

    public function test_people_edit_and_delete_only_their_own_comments(): void
    {
        $task = $this->task('Checkout page redesign', ['visible_to_client' => true]);
        $c = Livewire::actingAs($this->clientUser)->test(\App\Livewire\Client\Tasks::class)->call('open', $task->id)
            ->set('comment', 'Make it green')->call('addComment');
        $mine = TaskComment::where('body', 'Make it green')->firstOrFail();
        Carbon::setTestNow('2026-12-01 12:05:00');
        $c->call('startEdit', $mine->id)->set('editBody', 'Make it dark green')->call('saveEdit')->assertHasNoErrors()->assertSee('Make it dark green')->assertSee('edited');

        Livewire::actingAs($this->admin)->test(\App\Livewire\Work\Tasks::class)->call('open', $task->id)
            ->call('startReply', $mine->id)->set('reply', 'Sure')->call('addReply')
            ->call('startEdit', $mine->id)->assertNotFound();
        $reply = TaskComment::where('body', 'Sure')->firstOrFail();

        Livewire::actingAs($this->clientUser)->test(\App\Livewire\Client\Tasks::class)->call('open', $task->id)
            ->call('deleteComment', $reply->id)->assertNotFound();
        Livewire::actingAs($this->clientUser)->test(\App\Livewire\Client\Tasks::class)->call('open', $task->id)
            ->call('deleteComment', $mine->id)->assertDontSee('Make it dark green')->assertDontSee('Sure');
        $this->assertSame(0, TaskComment::where('task_id', $task->id)->count(), 'the reply goes with the comment');
    }

    public function test_the_client_dashboard_shows_counts_overview_activity_and_timesheets(): void
    {
        $this->task('Done last week', ['status' => 'completed', 'completed_at' => now()->subDays(3), 'visible_to_client' => true]);
        $this->task('Done long ago', ['status' => 'completed', 'completed_at' => now()->subDays(20), 'visible_to_client' => true]);
        $this->task('Working now', ['status' => 'in_progress', 'visible_to_client' => true, 'due_on' => '2026-11-20']);
        $this->task('Not shared', ['status' => 'todo']);

        $page = Livewire::actingAs($this->clientUser)->test(\App\Livewire\Client\Dashboard::class)
            ->assertSee('Welcome back')->assertSee('Tasks overview')->assertSee('Timesheet summary')->assertSee('Recent activity')
            ->assertSee('Source India')->assertSee('Open timesheet')->assertSee('Last 14 days')
            ->assertSee('Done last week')->assertDontSee('Done long ago')->assertDontSee('Not shared');
        $this->clientUser->update(['name' => '+91 9910119955']);
        Livewire::actingAs($this->clientUser->fresh())->test(\App\Livewire\Client\Dashboard::class)->assertDontSee('Welcome back, +91')->assertSee('Welcome back,');
        $page->set('days', 30)->assertSee('Done long ago');
        $page->set('days', 0)->assertSee('Done long ago')->assertSee('All time');
        $page->set('days', 1)->assertDontSee('Done last week')->assertSee('Today');
        $page->set('days', 99)->assertOk(); // an unknown period is ignored by the select, the page keeps working
        $page->set('days', 14)->set('project', $this->project->id)->assertSee('Source India');
        $this->actingAs($this->clientUser)->get(route('client.dashboard'))->assertOk()->assertSee('67%', false)->assertSee('Total tasks');
    }

    public function test_staff_tasks_show_client_and_project_columns_and_filter_by_client(): void
    {
        $this->task('Source India fix');
        $other = Project::create(['name' => 'Other Co site', 'status' => 'active']);
        Task::create(['title' => 'Unrelated work', 'assignee_id' => $this->dev->id, 'project_id' => $other->id, 'status' => 'todo', 'priority' => 'normal']);
        $client = $this->project->client;

        $page = Livewire::actingAs($this->admin)->test(\App\Livewire\Work\Tasks::class)
            ->assertSee('Client')->assertSee('Source India fix')->assertSee('Unrelated work');
        $page->set('client', $client->id)->assertSee('Source India fix')->assertDontSee('Unrelated work');
        // choosing another client drops a project that is not theirs
        $page->set('project', $other->id)->set('client', $client->id)->assertSet('project', null);
    }

    public function test_hidden_tasks_cannot_be_opened_by_the_client(): void
    {
        $hidden = $this->task('Internal refactor');
        Livewire::actingAs($this->clientUser)->test(\App\Livewire\Client\Tasks::class)->call('open', $hidden->id)->assertNotFound();
    }

    public function test_client_and_team_discuss_a_task_and_internal_comments_stay_internal(): void
    {
        $task = $this->task('Checkout page redesign', ['visible_to_client' => true]);

        Livewire::actingAs($this->clientUser)->test(\App\Livewire\Client\Tasks::class)
            ->call('open', $task->id)->set('comment', 'Can the button be green?')->call('addComment')->assertHasNoErrors();
        $question = TaskComment::where('body', 'Can the button be green?')->firstOrFail();
        $this->assertTrue($question->visible_to_client);
        $this->assertSame(1, $this->dev->user->notifications()->count(), 'the assignee is told about the client comment');

        // The team: an internal note, then a reply to the client.
        Livewire::actingAs($this->admin)->test(\App\Livewire\Work\Tasks::class)
            ->call('open', $task->id)->set('comment', 'Check with design first')->call('addComment')->assertHasNoErrors()
            ->call('startReply', $question->id)->set('reply', 'Yes, done by Friday.')->call('addReply')->assertHasNoErrors()
            ->assertSee('Check with design first')->assertSee('Internal')->assertSee('Yes, done by Friday.');
        $reply = TaskComment::where('body', 'Yes, done by Friday.')->firstOrFail();
        $this->assertTrue($reply->visible_to_client);
        $this->assertSame($question->id, $reply->parent_id);
        $this->assertFalse(TaskComment::where('body', 'Check with design first')->firstOrFail()->visible_to_client);
        $this->assertSame(1, $this->clientUser->notifications()->count(), 'the client is told about the reply only');

        // A comment marked for the client.
        Livewire::actingAs($this->admin)->test(\App\Livewire\Work\Tasks::class)
            ->call('open', $task->id)->set('comment', 'Preview is live')->set('commentForClient', true)->call('addComment')->assertHasNoErrors();

        Livewire::actingAs($this->clientUser)->test(\App\Livewire\Client\Tasks::class)->call('open', $task->id)
            ->assertSee('Can the button be green?')->assertSee('Yes, done by Friday.')->assertSee('Preview is live')
            ->assertDontSee('Check with design first')
            ->call('startReply', $question->id)->set('reply', 'Great, thanks')->call('addReply')->assertHasNoErrors()
            ->assertSee('Great, thanks');
    }

    public function test_the_client_cannot_comment_on_or_download_from_a_hidden_task(): void
    {
        $hidden = $this->task('Internal refactor');
        $this->expectException(\Illuminate\Database\Eloquent\ModelNotFoundException::class);
        app(\App\Services\ClientTaskService::class)->clientComment($hidden, $this->clientUser, 'hello');
    }

    public function test_staff_cannot_open_the_client_tasks_page(): void
    {
        $this->actingAs($this->admin)->get(route('client.tasks'))->assertForbidden();
    }
}
