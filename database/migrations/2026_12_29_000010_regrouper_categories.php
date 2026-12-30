<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('annonces')->whereIn('categorie', ['changement_salle', 'absence', 'rappel'])->update(['categorie' => 'autre']);
    }
};
