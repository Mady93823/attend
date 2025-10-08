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
        Schema::table('settings', function (Blueprint $table) {
            // Current Active Semester
            $table->integer('current_semester')->default(1)->comment('Current active semester (1-6)');
            $table->date('current_semester_start_date')->nullable();
            $table->date('current_semester_end_date')->nullable();
            
            // Semester History - Start Dates
            $table->date('semester_1_start')->nullable();
            $table->date('semester_2_start')->nullable();
            $table->date('semester_3_start')->nullable();
            $table->date('semester_4_start')->nullable();
            $table->date('semester_5_start')->nullable();
            $table->date('semester_6_start')->nullable();
            
            // Semester History - End Dates
            $table->date('semester_1_end')->nullable();
            $table->date('semester_2_end')->nullable();
            $table->date('semester_3_end')->nullable();
            $table->date('semester_4_end')->nullable();
            $table->date('semester_5_end')->nullable();
            $table->date('semester_6_end')->nullable();
            
            // Semester History - Closed Dates
            $table->timestamp('semester_1_closed_at')->nullable();
            $table->timestamp('semester_2_closed_at')->nullable();
            $table->timestamp('semester_3_closed_at')->nullable();
            $table->timestamp('semester_4_closed_at')->nullable();
            $table->timestamp('semester_5_closed_at')->nullable();
            $table->timestamp('semester_6_closed_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            // Drop current semester fields
            $table->dropColumn([
                'current_semester',
                'current_semester_start_date',
                'current_semester_end_date'
            ]);
            
            // Drop semester history start dates
            $table->dropColumn([
                'semester_1_start',
                'semester_2_start',
                'semester_3_start',
                'semester_4_start',
                'semester_5_start',
                'semester_6_start'
            ]);
            
            // Drop semester history end dates
            $table->dropColumn([
                'semester_1_end',
                'semester_2_end',
                'semester_3_end',
                'semester_4_end',
                'semester_5_end',
                'semester_6_end'
            ]);
            
            // Drop semester history closed dates
            $table->dropColumn([
                'semester_1_closed_at',
                'semester_2_closed_at',
                'semester_3_closed_at',
                'semester_4_closed_at',
                'semester_5_closed_at',
                'semester_6_closed_at'
            ]);
        });
    }
};
