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
        Schema::create('teams', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('name');
            $table->enum('role', ['dokter_hewan', 'groomer', 'vaksinasi', 'perawat_hewan'])->default('groomer');
            $table->string('photo')->nullable(); // path to image
            $table->text('bio')->nullable();
            $table->string('specialization')->nullable(); // e.g., "Spesialis Kucing", "Expert Grooming"
            $table->integer('experience_years')->default(0);
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('teams');
    }
};
