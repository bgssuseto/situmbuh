<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pregnancies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mother_id')->constrained('mothers')->onDelete('cascade');
            $table->integer('pregnancy_number')->default(1);
            $table->integer('pregnancy_spacing_months')->nullable();
            $table->decimal('hb_first_trimester', 4, 2)->nullable();
            $table->decimal('hb_third_trimester', 4, 2)->nullable();
            $table->decimal('lila_cm', 5, 2)->nullable();
            $table->integer('anc_visits')->nullable();
            $table->boolean('iron_tablet_consumption')->nullable();
            $table->string('hypertension_status', 100)->nullable();
            $table->decimal('tfu_cm', 5, 2)->nullable();
            $table->integer('gestational_age_weeks')->nullable();
            $table->boolean('multiple_pregnancy')->default(false);
            $table->text('infection_history')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pregnancies');
    }
};
