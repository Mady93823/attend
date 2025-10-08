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
        Schema::table('students', function (Blueprint $table) {
            // Add department_id foreign key
            $table->unsignedBigInteger('department_id')->nullable()->after('name');
            $table->foreign('department_id')->references('id')->on('departments')->onDelete('cascade');
            
            // Keep the old department column for now (will be removed after data migration)
            // $table->string('department')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropForeign(['department_id']);
            $table->dropColumn('department_id');
            // $table->string('department')->nullable(false)->change();
        });
    }
};
