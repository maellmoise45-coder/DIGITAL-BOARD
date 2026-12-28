@extends('layout')

@section('titre', 'Messages reçus')

@section('contenu')
    <h1>Messages reçus</h1>
    <p class="sous-titre">UC06 — Boîte de réception du président des étudiants.</p>

    @if($messages->isEmpty())
        <div class="carte"><p>Aucun message pour l'instant.</p></div>
    @endif

    @foreach($messages as $message)
        <div class="carte">
            <div style="display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap;align-items:baseline">
                <h3 style="margin:0">{{ $message->sujet }}</h3>
                <span class="etiquette {{ $message->lu ? 'et-publiee' : 'et-soumise' }}">
                    {{ $message->lu ? 'Traité' : 'Non lu' }}
                </span>
            </div>
            <p class="petit" style="margin:6px 0">
                De <strong>{{ $message->expediteur?->nomComplet() }}</strong>
                ({{ $message->expediteur?->matricule }}) —
                {{ $message->created_at->format('d/m/Y à H:i') }}
            </p>
            <p style="white-space:pre-wrap">{{ $message->message }}</p>

            @if(! $message->lu)
                <form method="POST" action="{{ url('messages') . '/' . ($message->id) . '/lu' }}">
                    @csrf
                    <button class="bouton bouton-petit bouton-vert" type="submit">Marquer comme traité</button>
                </form>
            @endif
        </div>
    @endforeach
@endsection
