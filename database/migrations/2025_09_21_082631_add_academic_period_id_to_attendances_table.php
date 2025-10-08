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
            $table->unsignedBigInteger('academic_period_id')->nullable()->after('year');
            $table->foreign('academic_period_id')->references('id')->on('academic_periods')->onDelete('set null');
            $table->index('academic_period_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropForeign(['academic_period_id']);
            $table->dropIndex(['academic_period_id']);
            $table->dropColumn('academic_period_id');
        });
    }
};
