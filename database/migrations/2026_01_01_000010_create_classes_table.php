<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Les 31 classes de l'ecole (voir rapport, partie I).
     */
    public function up(): void
    {
        Schema::create('classes', function (Blueprint $table) {
            $table->id();
            $table->string('nom')->unique();      // L1A, BA2C, SE3B...
            $table->unsignedSmallInteger('niveau'); // 1, 2 ou 3
            $table->string('filiere');            // Informatique, Software Engineering...
            $table->string('section')->default('francophone'); // francophone | anglophone
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('classes');
    }
};
