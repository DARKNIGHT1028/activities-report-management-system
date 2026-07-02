<?php
// =====================================
// Migration: create_admin_activities_table
// Creates the 'admin_activities' table for admin-created activities
// Columns: id, admin_name, activity_name, activity_date, number_of_participants, description, timestamps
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
        Schema::create('admin_activities', function (Blueprint $table) {
            $table->id();
            $table->string('admin_name');
            $table->string('activity_name');
            $table->date('activity_date');
            $table->integer('number_of_participants')->default(0);
            $table->text('description');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admin_activities');
    }
};
