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
        Schema::create('budgets', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();

            $table->foreignId('project_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('budget_type_id')->constrained('budget_types')->cascadeOnDelete();

            $table->decimal('area', 10, 2);
            $table->decimal('area_to_buy', 10, 2);
            $table->decimal('losses', 10, 2)->default(0);
            $table->decimal('optimization', 10, 2)->default(0);

            $table->decimal('direct_cost', 14, 2)->default(0);
            $table->decimal('indirect_cost', 14, 2)->default(0);
            $table->decimal('unit_price', 14, 2)->default(0);
            $table->decimal('final_price', 14, 2)->default(0);

            $table->string('status')->default('draft');
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('budgets');
    }
};
