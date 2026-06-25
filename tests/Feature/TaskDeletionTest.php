<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Space;
use App\Models\Task;
use App\Models\User;
use App\Models\Workspace;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class TaskDeletionTest extends TestCase
{
    use RefreshDatabase;

    private $workspace;
    private $owner;
    private $spaceAdmin;
    private $member;
    private $otherMember;
    private $space;

    protected function setUp(): void
    {
        parent::setUp();

        // Create workspace and users
        $this->owner = User::create([
            'first_name' => 'Workspace',
            'last_name' => 'Owner',
            'email' => 'owner@captain.test',
            'password' => bcrypt('password'),
        ]);
        $this->spaceAdmin = User::create([
            'first_name' => 'Space',
            'last_name' => 'Admin',
            'email' => 'spaceadmin@captain.test',
            'password' => bcrypt('password'),
        ]);
        $this->member = User::create([
            'first_name' => 'Regular',
            'last_name' => 'Member',
            'email' => 'member@captain.test',
            'password' => bcrypt('password'),
        ]);
        $this->otherMember = User::create([
            'first_name' => 'Other',
            'last_name' => 'Member',
            'email' => 'other@captain.test',
            'password' => bcrypt('password'),
        ]);

        $this->workspace = Workspace::create([
            'name' => 'Test Workspace',
            'slug' => 'test-workspace',
            'created_by' => $this->owner->id,
        ]);

        // Attach workspace roles
        DB::table('workspace_users')->insert([
            ['workspace_id' => $this->workspace->id, 'user_id' => $this->owner->id, 'workspace_role' => 'owner', 'joined_at' => now()],
            ['workspace_id' => $this->workspace->id, 'user_id' => $this->spaceAdmin->id, 'workspace_role' => 'space_admin', 'joined_at' => now()],
            ['workspace_id' => $this->workspace->id, 'user_id' => $this->member->id, 'workspace_role' => 'member', 'joined_at' => now()],
            ['workspace_id' => $this->workspace->id, 'user_id' => $this->otherMember->id, 'workspace_role' => 'member', 'joined_at' => now()],
        ]);

        $this->space = Space::create([
            'workspace_id' => $this->workspace->id,
            'name' => 'Engineering',
            'created_by' => $this->owner->id,
        ]);
    }

    public function test_workspace_owner_can_delete_task_directly(): void
    {
        $task = Task::create([
            'workspace_id' => $this->workspace->id,
            'title' => 'Task Title',
            'creator_id' => $this->member->id,
            'status' => 'To Do',
            'priority' => 'medium',
        ]);

        $response = $this->actingAs($this->owner)
            ->withSession(['active_workspace_id' => $this->workspace->id])
            ->delete(route('tasks.destroy', $task));

        $response->assertRedirect(route('tasks.index'));
        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
    }

    public function test_space_admin_can_delete_task_directly(): void
    {
        $task = Task::create([
            'workspace_id' => $this->workspace->id,
            'title' => 'Task Title',
            'creator_id' => $this->member->id,
            'status' => 'To Do',
            'priority' => 'medium',
        ]);

        $response = $this->actingAs($this->spaceAdmin)
            ->withSession(['active_workspace_id' => $this->workspace->id])
            ->delete(route('tasks.destroy', $task));

        $response->assertRedirect(route('tasks.index'));
        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
    }

    public function test_task_creator_can_delete_task_directly(): void
    {
        $task = Task::create([
            'workspace_id' => $this->workspace->id,
            'title' => 'Task Title',
            'creator_id' => $this->member->id,
            'status' => 'To Do',
            'priority' => 'medium',
        ]);

        $response = $this->actingAs($this->member)
            ->withSession(['active_workspace_id' => $this->workspace->id])
            ->delete(route('tasks.destroy', $task));

        $response->assertRedirect(route('tasks.index'));
        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
    }

    public function test_project_creator_can_delete_task_directly(): void
    {
        $project = Project::create([
            'workspace_id' => $this->workspace->id,
            'name' => 'Test Project',
            'created_by' => $this->member->id,
            'status' => 'planning',
        ]);

        $task = Task::create([
            'workspace_id' => $this->workspace->id,
            'project_id' => $project->id,
            'title' => 'Task Title',
            'creator_id' => $this->otherMember->id,
            'status' => 'To Do',
            'priority' => 'medium',
        ]);

        // Member (project creator) should be able to delete the task even though they did not create the task
        $response = $this->actingAs($this->member)
            ->withSession(['active_workspace_id' => $this->workspace->id])
            ->delete(route('tasks.destroy', $task));

        $response->assertRedirect(route('tasks.index'));
        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
    }

    public function test_unauthorized_user_cannot_delete_task(): void
    {
        $task = Task::create([
            'workspace_id' => $this->workspace->id,
            'title' => 'Task Title',
            'creator_id' => $this->member->id,
            'status' => 'To Do',
            'priority' => 'medium',
        ]);

        // otherMember is not owner, not spaceAdmin, not task creator, and there's no project.
        $response = $this->actingAs($this->otherMember)
            ->withSession(['active_workspace_id' => $this->workspace->id])
            ->delete(route('tasks.destroy', $task));

        $response->assertStatus(403);
        $this->assertDatabaseHas('tasks', ['id' => $task->id]);
    }
}
