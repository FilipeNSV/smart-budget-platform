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
        Schema::create('budget_items', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();

            $table->foreignId('budget_id')->constrained()->cascadeOnDelete();

            $table->string('group_key');
            $table->string('code')->nullable();
            $table->string('description');

            $table->string('unit')->nullable();
            $table->decimal('unit_cost', 14, 4)->nullable();
            $table->decimal('rate', 10, 2)->default(1);
            $table->decimal('quantity', 14, 4)->default(0);
            $table->decimal('total', 14, 2)->default(0);

            $table->boolean('is_manual')->default(false);
            $table->unsignedInteger('sort_order')->default(0);

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('budget_items');
    }
};
