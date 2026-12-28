@extends('layout')

@section('titre', 'Contacter le président')

@section('contenu')
    <h1>Contacter le président des étudiants</h1>
    <p class="sous-titre">UC06 — Un étudiant envoie un message au président.</p>

    <div class="carte" style="max-width:640px">
        <form method="POST" action="{{ url('contact') }}">
            @csrf

            <label for="sujet">Sujet</label>
            <input type="text" id="sujet" name="sujet" value="{{ old('sujet') }}"
                   maxlength="150" required placeholder="Ex. Demande d'attestation de scolarité">
            @error('sujet')<div class="champ-erreur">{{ $message }}</div>@enderror

            <label for="message">Message</label>
            <textarea id="message" name="message" required maxlength="5000">{{ old('message') }}</textarea>
            @error('message')<div class="champ-erreur">{{ $message }}</div>@enderror

            <div style="margin-top:14px">
                <button class="bouton" type="submit">Envoyer le message</button>
            </div>
        </form>
    </div>

    <div class="note">
        Le président consulte les messages reçus depuis son espace
        (<a href="{{ url('messages') }}">boîte de réception</a>).
    </div>
@endsection
