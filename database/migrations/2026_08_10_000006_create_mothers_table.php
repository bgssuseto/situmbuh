<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mothers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('puskesmas_id')->constrained('puskesmas')->onDelete('cascade');
            $table->string('nik', 20)->nullable()->unique();
            $table->string('name', 150);
            $table->date('birth_date')->nullable();
            $table->unsignedSmallInteger('age_at_registration')->nullable();
            $table->foreignId('education_id')->nullable()->constrained('mother_educations')->onDelete('set null');
            $table->foreignId('occupation_id')->nullable()->constrained('occupations')->onDelete('set null');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mothers');
    }
};
