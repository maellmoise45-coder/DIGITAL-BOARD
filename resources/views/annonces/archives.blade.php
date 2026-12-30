@extends('layout')

@section('titre', 'Archives')

@section('contenu')
    <h1>Archives du babillard</h1>
    <p class="sous-titre">
        Les annonces rangées ici restent consultables, mais n'encombrent plus la page d'accueil.
    </p>

    <div class="carte">
        <form method="GET" action="{{ url('archives') }}">
            <div class="ligne">
                <div>
                    <label for="recherche">Mot-clé</label>
                    <input type="text" id="recherche" name="recherche"
                           value="{{ $recherche }}" placeholder="titre ou contenu…">
                </div>
            </div>
            <div style="margin-top:12px">
                <button class="bouton" type="submit">Rechercher</button>
                <a class="bouton bouton-secondaire" href="{{ url('archives') }}">Réinitialiser</a>
                <a class="bouton bouton-secondaire" href="{{ url('/') }}">← Retour au babillard</a>
            </div>
        </form>
    </div>

    @if($annonces->isEmpty())
        <div class="carte">
            <p>Aucune annonce archivée pour le moment.</p>
        </div>
    @endif

    @foreach($annonces as $annonce)
        <div class="carte">
            <div style="display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap;align-items:baseline">
                <h3 style="margin:0">
                    <a href="{{ url('annonce/') . '/' . ($annonce->id) }}">{{ $annonce->titre }}</a>
                </h3>
                <span class="etiquette">📦 Archivée le {{ $annonce->archivee_le?->format('d/m/Y') }}</span>
            </div>

            <p class="petit" style="margin:6px 0 8px">
                <strong>{{ $annonce->libelleCategorie() }}</strong>
                · {{ $annonce->auteur ? $annonce->auteur->libelleRole() : 'Anonyme' }}
                · Publiée le {{ $annonce->publiee_le?->format('d/m/Y à H:i') ?? $annonce->created_at->format('d/m/Y') }}
                @unless(auth()->user()?->estEtudiant())
                    · Cible : {{ $annonce->cibleLisible() }}
                @endunless
                @if($annonce->pieces->count())
                    · {{ $annonce->pieces->count() }} pièce(s) jointe(s)
                @endif
            </p>

            <p style="margin:0">{{ \Illuminate\Support\Str::limit(strip_tags($annonce->contenu), 240) }}</p>
            <p style="margin:8px 0 0">
                <a href="{{ url('annonce/') . '/' . ($annonce->id) }}">Lire la suite →</a>
                @auth
                    @if(auth()->user()->peutValider() || auth()->user()->id === $annonce->auteur_id)
                        <form method="POST" action="{{ url('annonces') . '/' . ($annonce->id) . '/desarchiver' }}"
                              style="display:inline;margin-left:10px">
                            @csrf
                            <button class="bouton bouton-vert bouton-petit" type="submit">
                                ↩ Remettre sur le babillard
                            </button>
                        </form>
                    @endif
                @endauth
            </p>
        </div>
    @endforeach

    <div class="pagination">
        {{ $annonces->links() }}
    </div>
@endsection
