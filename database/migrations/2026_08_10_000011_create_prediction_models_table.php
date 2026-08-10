<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prediction_models', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('algorithm', 50); // Linear Regression, XGBoost, Random Forest
            $table->string('version', 50)->default('1.0.0');
            $table->string('target', 100);
            $table->json('features')->nullable();
            $table->decimal('accuracy', 6, 4)->nullable();
            $table->decimal('precision_score', 6, 4)->nullable();
            $table->decimal('recall_score', 6, 4)->nullable();
            $table->decimal('f1_score', 6, 4)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prediction_models');
    }
};
