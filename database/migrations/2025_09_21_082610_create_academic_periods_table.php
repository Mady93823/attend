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
        Schema::create('academic_periods', function (Blueprint $table) {
            $table->id();
            $table->year('academic_year'); // e.g., 2024
            $table->enum('semester', ['1st', '2nd', '3rd', 'summer']); // Semester type
            $table->string('period_name'); // e.g., "Fall 2024", "Spring 2024"
            $table->date('start_date'); // Semester start date
            $table->date('end_date'); // Semester end date
            $table->boolean('is_current')->default(false); // Current active period
            $table->boolean('is_active')->default(true); // Whether period is active
            $table->text('description')->nullable();
            $table->timestamps();
            
            // Indexes for better performance
            $table->index(['academic_year', 'semester']);
            $table->index('is_current');
            $table->index('is_active');
            
            // Unique constraint to ensure only one current period
            $table->unique(['academic_year', 'semester']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('academic_periods');
    }
};
