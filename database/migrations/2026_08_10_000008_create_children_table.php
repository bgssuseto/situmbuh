<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('children', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mother_id')->constrained('mothers')->onDelete('cascade');
            $table->foreignId('pregnancy_id')->nullable()->constrained('pregnancies')->onDelete('set null');
            $table->string('nik', 20)->nullable()->unique();
            $table->string('name', 150);
            $table->enum('gender', ['L', 'P'])->default('L');
            $table->date('birth_date');
            $table->string('birth_place', 150)->nullable();
            $table->boolean('bblr_status')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('children');
    }
};
