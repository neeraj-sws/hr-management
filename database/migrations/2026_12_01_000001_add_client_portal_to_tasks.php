<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Client portal tasks: a task is shown to the client only after the manager shows it; a comment is internal
 * unless it is marked for the client (the client's own comments always are); comments can answer another comment.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('tasks', 'visible_to_client')) {
            Schema::table('tasks', fn (Blueprint $table) => $table->boolean('visible_to_client')->default(false)->after('progress'));
        }
        if (! Schema::hasColumn('task_comments', 'visible_to_client')) {
            Schema::table('task_comments', function (Blueprint $table) {
                $table->boolean('visible_to_client')->default(false)->after('body');
                $table->unsignedBigInteger('parent_id')->nullable()->after('task_id');
                $table->index('parent_id');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('task_comments', 'visible_to_client')) {
            Schema::table('task_comments', function (Blueprint $table) {
                $table->dropIndex(['parent_id']);
                $table->dropColumn(['visible_to_client', 'parent_id']);
            });
        }
        if (Schema::hasColumn('tasks', 'visible_to_client')) Schema::table('tasks', fn (Blueprint $table) => $table->dropColumn('visible_to_client'));
    }
};
