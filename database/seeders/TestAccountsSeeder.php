<?php

namespace Database\Seeders;

use App\Models\Space;
use App\Models\User;
use App\Models\Workspace;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class TestAccountsSeeder extends Seeder
{
    public function run(): void
    {
        // ── 1. Create Users ───────────────────────────────────────────────
        $owner = User::updateOrCreate(
            ['email' => 'owner@captain.test'],
            [
                'first_name'        => 'Workspace',
                'last_name'         => 'Owner',
                'password'          => Hash::make('password'),
                'email_verified_at' => now(),
                'status'            => 'active',
            ]
        );

        $spaceAdmin = User::updateOrCreate(
            ['email' => 'spaceadmin@captain.test'],
            [
                'first_name'        => 'Space',
                'last_name'         => 'Admin',
                'password'          => Hash::make('password'),
                'email_verified_at' => now(),
                'status'            => 'active',
            ]
        );

        $member = User::updateOrCreate(
            ['email' => 'member@captain.test'],
            [
                'first_name'        => 'Regular',
                'last_name'         => 'Member',
                'password'          => Hash::make('password'),
                'email_verified_at' => now(),
                'status'            => 'active',
            ]
        );

        // ── 2. Create Workspace ──────────────────────────────────────────
        $workspace = Workspace::updateOrCreate(
            ['slug' => 'captain-test-ws'],
            [
                'name'                          => 'Captain Test Workspace',
                'slug'                          => 'captain-test-ws',
                'description'                   => 'Demo workspace for testing roles.',
                'type'                          => 'team',
                'join_code'                     => strtoupper(Str::random(8)),
                'allow_space_admin_add_members' => true,
                'allow_space_admin_add_guests'  => false,
                'created_by'                    => $owner->id,
            ]
        );

        // ── 3. Attach members to workspace with roles ────────────────────
        // Owner
        DB::table('workspace_users')->updateOrInsert(
            ['workspace_id' => $workspace->id, 'user_id' => $owner->id],
            ['workspace_role' => 'owner', 'joined_at' => now()]
        );

        // Space Admin
        DB::table('workspace_users')->updateOrInsert(
            ['workspace_id' => $workspace->id, 'user_id' => $spaceAdmin->id],
            ['workspace_role' => 'space_admin', 'joined_at' => now()]
        );

        // Member
        DB::table('workspace_users')->updateOrInsert(
            ['workspace_id' => $workspace->id, 'user_id' => $member->id],
            ['workspace_role' => 'member', 'joined_at' => now()]
        );

        // ── 4. Create a Space inside the workspace ───────────────────────
        $space = Space::updateOrCreate(
            ['workspace_id' => $workspace->id, 'name' => 'Design Team'],
            [
                'workspace_id' => $workspace->id,
                'name'         => 'Design Team',
                'description'  => 'Space for all design-related work.',
                'created_by'   => $owner->id,
            ]
        );

        // ── 5. Add space members ─────────────────────────────────────────
        DB::table('space_members')->updateOrInsert(
            ['space_id' => $space->id, 'user_id' => $spaceAdmin->id],
            ['role' => 'space_admin', 'added_at' => now()]
        );

        DB::table('space_members')->updateOrInsert(
            ['space_id' => $space->id, 'user_id' => $member->id],
            ['role' => 'member', 'added_at' => now()]
        );

        $this->command->info('✅ Test accounts seeded!');
        $this->command->table(
            ['Role', 'Email', 'Password'],
            [
                ['Workspace Owner', 'owner@captain.test',      'password'],
                ['Space Admin',     'spaceadmin@captain.test', 'password'],
                ['Member',          'member@captain.test',     'password'],
            ]
        );
    }
}
