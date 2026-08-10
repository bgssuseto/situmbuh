<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stunting_predictions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('child_id')->constrained('children')->onDelete('cascade');
            $table->foreignId('model_id')->nullable()->constrained('prediction_models')->onDelete('set null');
            $table->foreignId('requested_by')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('measurement_id')->nullable()->constrained('growth_measurements')->onDelete('cascade');
            $table->dateTime('prediction_date');
            $table->decimal('predicted_height', 6, 2)->nullable();
            $table->decimal('predicted_probability', 8, 6)->nullable();
            $table->enum('risk_level', ['rendah', 'sedang', 'tinggi'])->default('rendah');
            $table->text('recommendation')->nullable();
            $table->json('input_snapshot')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stunting_predictions');
    }
};
