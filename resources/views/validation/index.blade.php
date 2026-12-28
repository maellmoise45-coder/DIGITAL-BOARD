@extends('layout')

@section('titre', 'Validation des annonces')

@section('contenu')
    <h1>Annonces à valider</h1>
    <p class="sous-titre">UC09 — Valider ou rejeter · l'annonce validée devient visible pour sa cible.</p>

    @if($delegue)
        <div class="alerte message">
            Vous avez délégué vos droits de validation à <strong>{{ $delegue->nomComplet() }}</strong>
            ({{ $delegue->libelleRole() }}).
            <a href="{{ url('delegation') }}">Modifier</a>
        </div>
    @endif

    @if(! $peutValider && ! auth()->user()->estAdmin())
        <div class="message alerte">
            Vous consultez la file en lecture seule : seul le représentant résident (ou son délégué) décide.
        </div>
    @endif

    @if($annonces->isEmpty())
        <div class="carte"><p>Aucune annonce en attente de décision. Tout est à jour.</p></div>
    @endif

    @foreach($annonces as $annonce)
        <div class="carte">
            <div style="display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap;align-items:baseline">
                <h3 style="margin:0"><a href="{{ url('annonce/') . '/' . ($annonce->id) }}">{{ $annonce->titre }}</a></h3>
                <span class="etiquette et-{{ $annonce->statut }}">{{ $annonce->libelleStatut() }}</span>
            </div>

            <p class="petit" style="margin:6px 0">
                <strong>{{ $annonce->libelleCategorie() }}</strong>
                · {{ $annonce->auteur?->nomComplet() }} ({{ $annonce->auteur?->libelleRole() }})
                · Soumise le {{ $annonce->soumise_le?->format('d/m/Y à H:i') }}
                · Cible : {{ $annonce->cibleLisible() }}
                @if($annonce->pieces->count()) · {{ $annonce->pieces->count() }} pièce(s) jointe(s) @endif
            </p>

            <p style="margin:0 0 10px">{{ \Illuminate\Support\Str::limit(strip_tags($annonce->contenu), 300) }}</p>

            @if($annonce->statut === 'soumise' && ($peutValider || auth()->user()->estAdmin()))
                <div class="ligne">
                    <div>
                        <form method="POST" action="{{ url('validation') . '/' . ($annonce->id) . '/valider' }}">
                            @csrf
                            <button class="bouton bouton-vert" type="submit">Valider et publier</button>
                        </form>
                    </div>
                    <div>
                        <form method="POST" action="{{ url('validation') . '/' . ($annonce->id) . '/rejeter' }}">
                            @csrf
                            <label for="motif{{ $annonce->id }}" style="margin-top:0">Motif du rejet</label>
                            <input type="text" id="motif{{ $annonce->id }}" name="motif"
                                   placeholder="Obligatoire en cas de rejet" required maxlength="500">
                            <button class="bouton bouton-rouge bouton-petit" type="submit" style="margin-top:6px">
                                Rejeter
                            </button>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    @endforeach
@endsection
