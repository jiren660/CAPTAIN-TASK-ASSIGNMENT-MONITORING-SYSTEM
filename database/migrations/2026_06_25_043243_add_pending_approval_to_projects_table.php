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
        Schema::table('projects', function (Blueprint $table) {
            // Approval workflow: pending (space admin created), approved, rejected
            $table->enum('approval_status', ['pending', 'approved', 'rejected'])->default('approved')->after('status');
            // Project due date with time
            $table->dateTime('due_date')->nullable()->after('approval_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn(['approval_status', 'due_date']);
        });
    }
};
