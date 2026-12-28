@extends('layout')

@section('titre', 'Activation du compte')

@section('contenu')
    <h1>Activer mon compte</h1>
    <p class="sous-titre">UC01 — Saisissez les trois informations demandées lors de votre inscription.</p>

    <div class="carte" style="max-width:560px">
        <form method="POST" action="{{ url('activation/verifier') }}">
            @csrf

            <label for="matricule">Matricule</label>
            <input type="text" id="matricule" name="matricule" value="{{ old('matricule') }}"
                   placeholder="Ex. IAI25001" required autofocus>
            @error('matricule')<div class="champ-erreur">{{ $message }}</div>@enderror

            <label for="date_naissance">Date de naissance</label>
            <input type="date" id="date_naissance" name="date_naissance" value="{{ old('date_naissance') }}" required>
            @error('date_naissance')<div class="champ-erreur">{{ $message }}</div>@enderror

            <label for="code">Code reçu par e-mail</label>
            <input type="text" id="code" name="code" value="{{ old('code') }}"
                   placeholder="6 caractères" maxlength="8" required>
            @error('code')<div class="champ-erreur">{{ $message }}</div>@enderror

            <p class="petit" style="margin-top:14px">
                Le compte est créé par l'administrateur lors de l'import de la liste des étudiants.
                Vous n'avez pas encore de compte ? Contactez l'administration.
            </p>

            <button class="bouton" type="submit">Vérifier et continuer</button>
        </form>
    </div>

    <div class="note">
        <strong>Rappel (rapport, UC01) :</strong> matricule + date de naissance + code reçu par e-mail.
        Ensuite, vous choisissez votre mot de passe.
    </div>
@endsection
