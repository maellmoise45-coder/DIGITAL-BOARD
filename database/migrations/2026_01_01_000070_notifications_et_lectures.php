<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Etape 11 : notifications activables/desactivables a volonte
 * + badge vert du nombre de communiques non lus.
 *
 *  - users.notifications_actives : preference generale (push + emails) ;
 *  - annonces_lues                : suivi des communiques deja ouverts.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('notifications_actives')->default(true);
        });

        Schema::create('annonces_lues', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('annonce_id')->constrained()->cascadeOnDelete();
            $table->timestamp('lu_le')->nullable();
            $table->timestamps();
            $table->unique(['user_id', 'annonce_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('annonces_lues');
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('notifications_actives');
        });
    }
};
