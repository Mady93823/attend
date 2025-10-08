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
        Schema::create('student_batches', function (Blueprint $table) {
            $table->id();
            $table->string('batch_name'); // e.g., "Batch 2022", "2022 Intake"
            $table->year('admission_year'); // Year students were admitted
            $table->integer('duration_years')->default(4); // Program duration in years
            $table->date('start_date'); // When this batch started
            $table->date('expected_graduation_date'); // Expected graduation date
            $table->enum('status', ['active', 'graduated', 'inactive'])->default('active');
            $table->text('description')->nullable();
            $table->timestamps();
            
            // Indexes for better performance
            $table->index('admission_year');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_batches');
    }
};
