<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('annonces', function (Blueprint $table) {
            $table->id();
            $table->string('titre');
            $table->longText('contenu');
            $table->string('categorie');          // communiquie, discipline, frais, examens, changement_salle, absence, rappel
            $table->string('statut')->default('brouillon'); // brouillon, soumise, publiee, rejettee
            $table->foreignId('auteur_id')->constrained('users');
            $table->foreignId('valideur_id')->nullable()->constrained('users');
            $table->string('motif_rejet')->nullable();
            $table->timestamp('soumise_le')->nullable();
            $table->timestamp('publiee_le')->nullable();
            $table->timestamp('traitee_le')->nullable();
            $table->timestamps();

            $table->index('statut');
            $table->index('categorie');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('annonces');
    }
};
