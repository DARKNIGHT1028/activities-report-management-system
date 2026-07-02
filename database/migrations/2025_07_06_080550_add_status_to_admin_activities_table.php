<?php
// =====================================
// Migration: add_status_to_admin_activities_table
// Adds 'status' column (upcoming/completed) to 'admin_activities' table
// =====================================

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
        Schema::table('admin_activities', function (Blueprint $table) {
            $table->enum('status', ['upcoming', 'completed'])->default('upcoming')->after('description');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('admin_activities', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};
