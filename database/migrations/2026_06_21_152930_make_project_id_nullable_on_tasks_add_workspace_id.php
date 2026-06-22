<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            // Make project_id nullable so tasks can exist without a project
            $table->foreignId('project_id')->nullable()->change();

            // Add workspace_id so standalone tasks know which workspace they belong to
            if (!Schema::hasColumn('tasks', 'workspace_id')) {
                $table->foreignId('workspace_id')->nullable()->after('project_id')->constrained('workspaces')->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropForeign(['workspace_id']);
            $table->dropColumn('workspace_id');
            $table->foreignId('project_id')->nullable(false)->change();
        });
    }
};
