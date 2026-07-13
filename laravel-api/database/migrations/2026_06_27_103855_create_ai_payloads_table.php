<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_payloads', function (Blueprint $table) {
            $table->id(); // Primary key auto-increment ID
            $table->string('customer_id'); // Tracks which user sent it
            $table->text('raw_text'); // Stores the unorganized raw text input
            $table->string('ai_sentiment')->nullable(); // Where Claude drops the sentiment evaluation
            $table->integer('urgency_score')->nullable(); // Where Claude drops the urgency metrics
            $table->timestamps(); // Generates created_at and updated_at logs
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_payloads');
    }
};