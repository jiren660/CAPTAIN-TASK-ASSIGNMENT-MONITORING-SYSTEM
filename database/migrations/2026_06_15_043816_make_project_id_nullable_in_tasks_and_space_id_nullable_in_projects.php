<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Make space_id nullable in projects (project doesn't require a space)
     * and project_id nullable in tasks (standalone tasks without a project).
     */
    public function up(): void
    {
        // Drop the old foreign key, change to nullable, re-add constraint
        Schema::table('projects', function (Blueprint $table) {
            $table->dropForeign(['space_id']);
            $table->foreignId('space_id')->nullable()->change();
            $table->foreign('space_id')->references('id')->on('spaces')->nullOnDelete();
        });

        Schema::table('tasks', function (Blueprint $table) {
            $table->dropForeign(['project_id']);
            $table->foreignId('project_id')->nullable()->change();
            $table->foreign('project_id')->references('id')->on('projects')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropForeign(['project_id']);
            $table->foreignId('project_id')->nullable(false)->change();
            $table->foreign('project_id')->references('id')->on('projects')->cascadeOnDelete();
        });

        Schema::table('projects', function (Blueprint $table) {
            $table->dropForeign(['space_id']);
            $table->foreignId('space_id')->nullable(false)->change();
            $table->foreign('space_id')->references('id')->on('spaces')->cascadeOnDelete();
        });
    }
};
