<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('notify_assignment')->default(true)->after('week_start');
            $table->boolean('notify_task_status')->default(true)->after('notify_assignment');
            $table->boolean('notify_projects')->default(true)->after('notify_task_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['notify_assignment', 'notify_task_status', 'notify_projects']);
        });
    }
};
