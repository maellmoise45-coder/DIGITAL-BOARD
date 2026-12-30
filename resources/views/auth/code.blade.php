@extends('layout')

@section('titre', 'Code de vérification')

@section('contenu')
    <h1>Saisir le code</h1>
    <p class="sous-titre">UC01 — Étape 2 sur 3 : saisissez le code reçu par e-mail.</p>

    <div class="carte" style="max-width:560px">
        <form method="POST" action="{{ url('activation/verifier') }}">
            @csrf

            <p class="petit" style="margin-top:0">
                Code envoyé à <strong>{{ $email }}</strong>.
            </p>

            <label for="code">Code de vérification</label>
            <input type="text" id="code" name="code" value="{{ old('code') }}"
                   placeholder="6 caractères" maxlength="8" required autofocus
                   style="text-transform:uppercase;letter-spacing:6px;font-size:22px;text-align:center">
            @error('code')<div class="champ-erreur">{{ $message }}</div>@enderror

            <button class="bouton" type="submit">Vérifier et continuer</button>
        </form>

        <form method="POST" action="{{ url('activation/renvoyer') }}" style="margin-top:10px">
            @csrf
            <button class="bouton bouton-secondaire" type="submit">Renvoyer le code</button>
        </form>
    </div>

    <div class="note">
        <strong>Étapes :</strong> 1) matricule + e-mail → <strong>2) code reçu</strong> → 3) choix du mot de passe.
        <a href="{{ url('activation') }}">← Changer de compte</a>
    </div>
@endsection
