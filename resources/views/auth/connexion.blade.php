@extends('layout')

@section('titre', 'Connexion')

@section('contenu')
    <h1>Connexion</h1>
    <p class="sous-titre">UC02 — Ouvrir une session avec votre matricule.</p>

    <div class="carte" style="max-width:560px;background:#eef4ff;border-top-color:#2F5496">
        <strong style="color:#2F5496">📱 Avant de commencer : installez DIGITAL-BOARD</strong>
        <p style="margin:6px 0 10px;font-size:15px">
            Sur téléphone ou sur bureau : l'application s'ouvre en un geste et les notifications
            arrivent plus vite, même quand elle est fermée.
        </p>
        <a class="bouton" href="{{ url('installation') }}">Ouvrir l'assistant d'installation</a>
    </div>

    <div class="carte" style="max-width:560px">
        <form method="POST" action="{{ url('connexion') }}">
            @csrf

            <label for="matricule">Matricule</label>
            <input type="text" id="matricule" name="matricule" value="{{ old('matricule') }}"
                   placeholder="Ex. IAI25001" required autofocus>
            @error('matricule')<div class="champ-erreur">{{ $message }}</div>@enderror

            <label for="password">Mot de passe</label>
            <input type="password" id="password" name="password" required>
            @error('password')<div class="champ-erreur">{{ $message }}</div>@enderror

            <label class="case" style="margin-top:12px">
                <input type="checkbox" name="remember" value="1"> Rester connecté
            </label>

            <div style="margin-top:16px">
                <button class="bouton" type="submit">Se connecter</button>
                <a class="bouton bouton-secondaire" href="{{ url('activation') }}">Activer un compte</a>
            </div>
        </form>
    </div>

    <div class="note">
        Comptes de démonstration (mot de passe <code>password123</code>) :
        voir la page « Comptes » de l'administrateur.
    </div>
@endsection
