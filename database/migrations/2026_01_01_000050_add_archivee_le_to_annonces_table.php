<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Archivage des annonces (fonction "range le tableau") :
 * une annonce archivee sort de la page d'accueil mais reste
 * consultable dans la rubrique Archives.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('annonces', function (Blueprint $table) {
            $table->timestamp('archivee_le')->nullable()->after('traitee_le');
        });
    }

    public function down(): void
    {
        Schema::table('annonces', function (Blueprint $table) {
            $table->dropColumn('archivee_le');
        });
    }
};
