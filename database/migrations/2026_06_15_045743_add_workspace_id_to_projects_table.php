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
        Schema::table('projects', function (Blueprint $table) {
            $table->foreignId('workspace_id')->nullable()->after('id')->constrained('workspaces')->cascadeOnDelete();
        });

        // Update existing projects to set workspace_id based on their space's workspace
        if (DB::getDriverName() === 'sqlite') {
            DB::statement('UPDATE projects SET workspace_id = (SELECT workspace_id FROM spaces WHERE spaces.id = projects.space_id) WHERE space_id IS NOT NULL');
        } else {
            DB::statement('UPDATE projects p INNER JOIN spaces s ON p.space_id = s.id SET p.workspace_id = s.workspace_id WHERE p.space_id IS NOT NULL');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropForeign(['workspace_id']);
            $table->dropColumn('workspace_id');
        });
    }
};
