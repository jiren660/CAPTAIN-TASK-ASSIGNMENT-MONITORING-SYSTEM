<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Drop foreign key and column from workspace_users
        Schema::table('workspace_users', function (Blueprint $table) {
            $table->dropForeign(['role_id']);
            $table->dropColumn('role_id');
        });

        // Drop roles table
        Schema::dropIfExists('roles');
    }

    public function down(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name')->unique();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::table('workspace_users', function (Blueprint $table) {
            $table->unsignedInteger('role_id')->nullable()->after('user_id');
            $table->foreign('role_id')->references('id')->on('roles')->restrictOnDelete();
        });
    }
};
