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
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();

            $table->foreignId('user_actor_id')->constrained('users')->restrictOnDelete();

            $table->string('model_type');
            $table->uuid('model_uuid');

            $table->string('event', 50)->default('info');
            $table->string('title');
            $table->text('description')->nullable();

            $table->timestamps();

            $table->index(['user_actor_id', 'created_at']);
            $table->index(['model_type', 'model_uuid', 'created_at']);
            $table->index(['event', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};
