<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('api_logs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('api_token_id')->nullable()->constrained('api_tokens')->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();

            // New: domain info
            $table->string('host')->nullable();
            $table->string('client')->nullable();

            // Endpoint without domain + without parameters
            $table->string('endpoint');
            $table->string('method', 10);
            $table->unsignedSmallInteger('status_code')->nullable();

            $table->unsignedInteger('response_time_ms')->nullable();

            $table->string('ip', 45)->nullable();
            $table->text('user_agent')->nullable();

            // Save API params (GET + POST) as JSON string
            $table->json('params')->nullable();

            $table->timestamps();

            // Indexes
            $table->index(['api_token_id', 'created_at']);
            $table->index(['user_id']);
            $table->index(['endpoint']);
            $table->index(['host']);
            $table->index(['client']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('api_logs');
    }
};
