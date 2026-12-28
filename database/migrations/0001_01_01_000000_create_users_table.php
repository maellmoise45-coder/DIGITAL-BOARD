<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Table des comptes utilisateurs du babillard.
     * Un compte est cree inactif (activation par matricule + date de
     * naissance + code recu par e-mail).
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('matricule')->unique();
            $table->string('nom');
            $table->string('prenom');
            $table->string('email')->unique();
            $table->date('date_naissance')->nullable();
            $table->string('role')->default('etudiant'); // admin, representant, delegue, daa, resp_niveau, enseignant, president, etudiant
            $table->unsignedBigInteger('classe_id')->nullable();
            $table->unsignedSmallInteger('niveau')->nullable(); // niveau du responsable (resp_niveau)
            $table->boolean('actif')->default(false);
            $table->string('code_activation', 8)->nullable();
            $table->timestamp('code_expire_le')->nullable();
            $table->boolean('delegation_active')->default(false);
            $table->unsignedBigInteger('delegue_de')->nullable();
            $table->string('password')->nullable();
            $table->rememberToken();
            $table->timestamps();

            $table->index('classe_id');
            $table->index('role');
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
