<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('academic_periods')) {
            Schema::create('academic_periods', function (Blueprint $table) {
                $table->id();
                $table->integer('academic_year');
                $table->string('semester', 20); // '1st', '2nd', '3rd', 'summer'
                $table->string('period_name', 100);
                $table->date('start_date');
                $table->date('end_date');
                $table->boolean('is_current')->default(false);
                $table->boolean('is_active')->default(true);
                $table->text('description')->nullable();
                $table->timestamps();

                // Indexes
                $table->index(['academic_year', 'semester']);
                $table->index('is_current');
                $table->index('is_active');
                $table->index(['start_date', 'end_date']);

                // Unique constraint to ensure only one current period
                $table->unique(['is_current'], 'unique_current_period')->where('is_current', true);
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('academic_periods');
    }
};