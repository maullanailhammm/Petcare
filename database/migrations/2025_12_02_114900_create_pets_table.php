<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
    Schema::create('pets', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->enum('species', ['cat','dog','bird','other'])->default('other');
        $table->string('owner_name');
        $table->enum('service', ['grooming','vaccination','checkup','treatment'])->default('grooming');
        $table->integer('price');
        $table->enum('status', ['pending','in_progress','done'])->default('pending');
        $table->timestamps();
        $table->softDeletes();
    });
    }

    public function down(): void
    {
        Schema::dropIfExists('pets');
    }
};
