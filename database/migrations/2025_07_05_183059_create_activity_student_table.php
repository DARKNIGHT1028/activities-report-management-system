<?php
// =====================================
// Migration: create_activity_student_table
// Creates the pivot table 'activity_student' for student-activity responses
// Columns: id, student_id, admin_activity_id, status, timestamps
// Foreign keys: student_id -> users, admin_activity_id -> admin_activities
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
        Schema::create('activity_student', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('student_id');
            $table->unsignedBigInteger('admin_activity_id');
            $table->enum('status', ['accept', 'reject'])->nullable();
            $table->timestamps();

            $table->foreign('student_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('admin_activity_id')->references('id')->on('admin_activities')->onDelete('cascade');
            $table->unique(['student_id', 'admin_activity_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activity_student');
    }
};
