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
            $table->integer('semester')->nullable()->after('status');
            $table->integer('year')->nullable()->after('semester');
            
            // Add index for better query performance
            $table->index(['semester', 'year']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropIndex(['semester', 'year']);
            $table->dropColumn(['semester', 'year']);
        });
    }
};
