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
        Schema::table('attendances', function (Blueprint $table) {
            // Drop the existing foreign key constraint
            $table->dropForeign(['student_id']);
            
            // Make student_id nullable to preserve attendance records when student is deleted
            $table->unsignedBigInteger('student_id')->nullable()->change();
            
            // Add a new foreign key constraint that sets student_id to null when student is deleted
            $table->foreign('student_id')->references('id')->on('students')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            // Drop the modified foreign key constraint
            $table->dropForeign(['student_id']);
            
            // Make student_id non-nullable again
            $table->unsignedBigInteger('student_id')->nullable(false)->change();
            
            // Restore the original cascade constraint
            $table->foreign('student_id')->references('id')->on('students')->onDelete('cascade');
        });
    }
};