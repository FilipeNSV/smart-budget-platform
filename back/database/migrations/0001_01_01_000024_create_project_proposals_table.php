<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('project_proposals', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();

            $table->foreignId('project_id')->constrained()->cascadeOnDelete();

            $table->string('proposal_number')->unique();
            $table->string('title')->nullable();
            $table->string('client_name')->nullable();
            $table->date('issue_date')->nullable();
            $table->unsignedInteger('validity_days')->nullable();
            $table->decimal('total_value', 14, 2)->default(0);
            $table->text('additional_information')->nullable();
            $table->unsignedInteger('version')->default(1);

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_proposals');
    }
};
