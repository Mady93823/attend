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
            $table->boolean('chatbot_enabled')->default(false);
            $table->string('chatbot_api_provider')->default('gemini'); // gemini, openai, etc.
            $table->text('chatbot_api_key')->nullable();
            $table->string('chatbot_model')->default('gemini-pro');
            $table->integer('chatbot_max_tokens')->default(1000);
            $table->decimal('chatbot_temperature', 3, 2)->default(0.7);
            $table->text('chatbot_system_prompt')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn([
                'chatbot_enabled',
                'chatbot_api_provider',
                'chatbot_api_key',
                'chatbot_model',
                'chatbot_max_tokens',
                'chatbot_temperature',
                'chatbot_system_prompt'
            ]);
        });
    }
};
