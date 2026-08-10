<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('child_monitoring_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('child_id')->constrained('children')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->date('monitoring_date');
            $table->text('notes');
            $table->text('intervention')->nullable();
            $table->string('follow_up_status', 50)->nullable()->default('Dalam Pemantauan');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('child_monitoring_notes');
    }
};
