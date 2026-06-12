<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Enhance workspaces table
        Schema::table('workspaces', function (Blueprint $table) {
            $table->string('slug')->unique()->nullable()->after('name');
            $table->text('description')->nullable()->after('slug');
            $table->enum('type', ['company', 'team', 'personal'])->default('personal')->after('description');
            $table->string('join_code', 10)->unique()->nullable()->after('type');
            $table->boolean('allow_space_admin_add_members')->default(true)->after('join_code');
        });

        // Add role enum directly to workspace_users pivot
        Schema::table('workspace_users', function (Blueprint $table) {
            $table->enum('workspace_role', ['owner', 'space_admin', 'member', 'guest'])->default('guest')->after('role_id');
        });

        // Workspace join requests
        Schema::create('workspace_join_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workspace_id')->constrained('workspaces')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->enum('status', ['pending', 'accepted', 'rejected'])->default('pending');
            $table->text('message')->nullable();
            $table->timestamps();
            $table->unique(['workspace_id', 'user_id']);
        });

        // Space members with role
        Schema::create('space_members', function (Blueprint $table) {
            $table->foreignId('space_id')->constrained('spaces')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->enum('role', ['space_admin', 'member'])->default('member');
            $table->timestamp('added_at')->useCurrent();
            $table->primary(['space_id', 'user_id']);
        });

        // Add description and created_by to spaces
        Schema::table('spaces', function (Blueprint $table) {
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete()->after('description');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('space_members');
        Schema::dropIfExists('workspace_join_requests');

        Schema::table('spaces', function (Blueprint $table) {
            $table->dropForeign(['created_by']);
            $table->dropColumn('created_by');
        });

        Schema::table('workspace_users', function (Blueprint $table) {
            $table->dropColumn('workspace_role');
        });

        Schema::table('workspaces', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropUnique(['join_code']);
            $table->dropColumn(['slug', 'description', 'type', 'join_code', 'allow_space_admin_add_members']);
        });
    }
};
