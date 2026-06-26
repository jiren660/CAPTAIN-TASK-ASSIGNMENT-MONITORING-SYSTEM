<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasColumn('tasks', 'workspace_id')) {
            Schema::table('tasks', function (Blueprint $table) {
                $table->foreignId('workspace_id')->nullable()->after('id')->constrained('workspaces')->cascadeOnDelete();
            });
        }

        // Set workspace_id based on project's workspace if available
        if (DB::getDriverName() === 'sqlite') {
            DB::statement('UPDATE tasks SET workspace_id = (SELECT workspace_id FROM projects WHERE projects.id = tasks.project_id) WHERE project_id IS NOT NULL');
        } else {
            DB::statement('UPDATE tasks t INNER JOIN projects p ON t.project_id = p.id SET t.workspace_id = p.workspace_id WHERE t.project_id IS NOT NULL');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropForeign(['workspace_id']);
            $table->dropColumn('workspace_id');
        });
    }
};
