<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TaskComment extends Model
{
    use Concerns\BelongsToEmployeeCompany;

    /** A login limited to one company sees this only when its Task is of that company. */
    public function companyOwner(): array { return ['task_id', Task::class]; }

    protected $fillable = ['task_id', 'parent_id', 'user_id', 'body', 'visible_to_client'];
    protected $casts = ['visible_to_client' => 'boolean'];

    public function task(): BelongsTo { return $this->belongsTo(Task::class); }
    public function author(): BelongsTo { return $this->belongsTo(User::class, 'user_id'); }
    public function parent(): BelongsTo { return $this->belongsTo(self::class, 'parent_id'); }
    public function replies(): \Illuminate\Database\Eloquent\Relations\HasMany { return $this->hasMany(self::class, 'parent_id')->oldest('id'); }

    /** Written by a client-portal login. */
    public function byClient(): bool { return (bool) $this->author?->client_id; }
}
