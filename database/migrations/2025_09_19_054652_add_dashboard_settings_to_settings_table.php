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
            $table->integer('top_performers_threshold')->default(85)->after('updated_at');
            $table->integer('need_attention_threshold')->default(75)->after('top_performers_threshold');
            $table->integer('long_absent_days')->default(3)->after('need_attention_threshold');
            $table->integer('frequent_bunkers_threshold')->default(3)->after('long_absent_days');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn([
                'top_performers_threshold',
                'need_attention_threshold', 
                'long_absent_days',
                'frequent_bunkers_threshold'
            ]);
        });
    }
};
