@extends('layout')

@section('titre', 'Activation du compte')

@section('contenu')
    <h1>Activer mon compte</h1>
    <p class="sous-titre">UC01 — Étape 1 sur 3 : nous envoyons un code sur votre adresse e-mail.</p>

    <div class="carte" style="max-width:560px">
        <form method="POST" action="{{ url('activation/envoyer-code') }}">
            @csrf

            <label for="matricule">Matricule</label>
            <input type="text" id="matricule" name="matricule" value="{{ old('matricule') }}"
                   placeholder="Ex. IAI25001" required autofocus>
            @error('matricule')<div class="champ-erreur">{{ $message }}</div>@enderror

            <label for="email">Adresse e-mail</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}"
                   placeholder="Ex. prenom.nom@gmail.com" required>
            @error('email')<div class="champ-erreur">{{ $message }}</div>@enderror

            <p class="petit" style="margin-top:14px">
                C'est l'adresse renseignée par l'administrateur lors de la création du compte.
                Vous recevrez un code à 6 chiffres valable 15 minutes.
            </p>

            <button class="bouton" type="submit">Recevoir mon code par e-mail</button>
        </form>
    </div>

    <div class="note">
        <strong>Étapes :</strong> 1) matricule + e-mail → 2) code reçu → 3) choix du mot de passe.
        Vous n'avez pas encore de compte ? Contactez l'administration.
    </div>
@endsection
