@extends('layout')

@section('titre', 'Choix du mot de passe')

@section('contenu')
    <h1>Choisir un mot de passe</h1>
    <p class="sous-titre">UC01 — Étape 3 sur 3 : choisissez votre mot de passe.</p>

    <div class="carte" style="max-width:560px">
        <form method="POST" action="{{ url('activation/finaliser') }}">
            @csrf

            <label for="password">Nouveau mot de passe</label>
            <input type="password" id="password" name="password" minlength="8" required autofocus>
            @error('password')<div class="champ-erreur">{{ $message }}</div>@enderror

            <label for="password_confirmation">Confirmer le mot de passe</label>
            <input type="password" id="password_confirmation" name="password_confirmation" minlength="8" required>

            <p class="petit" style="margin-top:14px">8 caractères minimum.</p>

            <button class="bouton" type="submit">Activer mon compte</button>
        </form>
    </div>
@endsection
