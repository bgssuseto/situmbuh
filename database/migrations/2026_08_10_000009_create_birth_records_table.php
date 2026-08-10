<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('birth_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('child_id')->constrained('children')->onDelete('cascade');
            $table->decimal('birth_weight_gram', 7, 2);
            $table->decimal('birth_length_cm', 5, 2);
            $table->decimal('birth_head_circumference_cm', 5, 2)->nullable();
            $table->integer('gestational_age_weeks')->nullable();
            $table->date('birth_date');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('birth_records');
    }
};
