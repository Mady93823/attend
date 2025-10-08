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
        Schema::create('archived_attendances', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('original_attendance_id')->comment('Original attendance record ID');
            $table->unsignedBigInteger('student_id');
            $table->integer('semester_number')->comment('Semester number (1-6)');
            $table->date('date');
            $table->enum('status', ['present', 'absent', 'late', 'excused']);
            $table->unsignedBigInteger('recorded_by')->nullable();
            $table->text('edit_reason')->nullable();
            $table->timestamp('archived_at');
            $table->timestamps();
            
            // Foreign key constraints
            $table->foreign('student_id')->references('id')->on('students')->onDelete('cascade');
            $table->foreign('recorded_by')->references('id')->on('users')->onDelete('set null');
            
            // Indexes for better performance
            $table->index(['student_id', 'semester_number']);
            $table->index(['semester_number', 'date']);
            $table->index('archived_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('archived_attendances');
    }
};
