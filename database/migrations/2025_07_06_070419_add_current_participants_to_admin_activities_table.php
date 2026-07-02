<?php
// =====================================
// Migration: add_current_participants_to_admin_activities_table
// Adds 'current_participants' column to 'admin_activities' table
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
            $table->integer('current_participants')->default(0)->after('number_of_participants');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('admin_activities', function (Blueprint $table) {
            $table->dropColumn('current_participants');
        });
    }
};
