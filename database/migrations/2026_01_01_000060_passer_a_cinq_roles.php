<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Reduction des 8 roles historiques aux 5 roles du nouveau cahier des charges :
 *   admin                    -> super_admin
 *   representant, delegue,
 *   daa, resp_niveau         -> administrateur  (représentant + délégués réunis)
 *   enseignant, president,
 *   etudiant                 -> inchanges
 *
 * Les delegations (UC11) deviennent inutiles : on remet leurs drapeaux a zero.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('users')->where('role', 'admin')->update(['role' => 'super_admin']);

        DB::table('users')
            ->whereIn('role', ['representant', 'delegue', 'daa', 'resp_niveau'])
            ->update(['role' => 'administrateur']);

        DB::table('users')->update([
            'delegation_active' => false,
            'delegue_de' => null,
        ]);
    }

    public function down(): void
    {
        // Retour possible vers l'ancien modele : l'ancien « admin » devient
        // « super_admin », l'ancien « representant » devient « administrateur ».
        DB::table('users')->where('role', 'super_admin')->update(['role' => 'admin']);
        DB::table('users')->where('role', 'administrateur')->update(['role' => 'representant']);
    }
};
