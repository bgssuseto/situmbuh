<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('growth_measurements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('child_id')->constrained('children')->onDelete('cascade');
            $table->foreignId('recorded_by')->nullable()->constrained('users')->onDelete('set null');
            $table->date('measurement_date');
            $table->integer('age_month');
            $table->decimal('weight_kg', 6, 3)->nullable();
            $table->decimal('height_cm', 6, 2)->nullable();
            $table->decimal('head_circumference_cm', 6, 2)->nullable();
            $table->decimal('bmi', 6, 3)->nullable();
            $table->string('measurement_source', 50)->default('Posyandu');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['child_id', 'measurement_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('growth_measurements');
    }
};
