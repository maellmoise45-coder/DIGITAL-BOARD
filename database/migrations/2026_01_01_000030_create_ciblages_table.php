<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Destinataires d'une annonce (UC14) :
     *   type = ecole | personnel | niveau | filiere | classe
     *   valeur = "1" (niveau), "Informatique" (filiere), "L2A" (classe)
     */
    public function up(): void
    {
        Schema::create('ciblages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('annonce_id')->constrained()->cascadeOnDelete();
            $table->string('type');
            $table->string('valeur');
            $table->timestamps();

            $table->unique(['annonce_id', 'type', 'valeur']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ciblages');
    }
};
