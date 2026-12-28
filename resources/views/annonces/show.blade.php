@extends('layout')

@section('titre', $annonce->titre)

@section('contenu')
    <p><a href="{{ url('/') }}">← Retour aux annonces</a></p>

    <div class="carte">
        <div style="display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap;align-items:baseline">
            <h1 style="margin:0">{{ $annonce->titre }}</h1>
            <span class="etiquette et-{{ $annonce->statut }}">{{ $annonce->libelleStatut() }}</span>
        </div>

        <p class="petit" style="margin:8px 0">
            <strong>{{ $annonce->libelleCategorie() }}</strong>
            · Publié par {{ $annonce->auteur?->nomComplet() }} ({{ $annonce->auteur?->libelleRole() }})
            @if($annonce->publiee_le)
                · le {{ $annonce->publiee_le->format('d/m/Y à H:i') }}
            @endif
            <br>
            Cible : <strong>{{ $annonce->cibleLisible() }}</strong>
            @if($annonce->valideur)
                <br>Validé par {{ $annonce->valideur->nomComplet() }} le {{ $annonce->traitee_le?->format('d/m/Y à H:i') }}
            @endif
        </p>

        @if($annonce->statut === 'rejettee' && $annonce->motif_rejet)
            <div class="message erreur">
                <strong>Rejetée :</strong> {{ $annonce->motif_rejet }}
            </div>
        @endif

        <div style="white-space:pre-wrap">{{ $annonce->contenu }}</div>

        @if($annonce->pieces->count())
            <h2>Pièces jointes (UC05, UC15)</h2>
            <table>
                <thead>
                    <tr><th>Fichier</th><th>Taille</th><th>Type</th><th></th></tr>
                </thead>
                <tbody>
                    @foreach($annonce->pieces as $piece)
                        <tr>
                            <td>{{ $piece->nom_original }}</td>
                            <td>{{ $piece->tailleLisible() }}</td>
                            <td>{{ $piece->mime ?? '—' }}</td>
                            <td>
                                <a class="bouton bouton-petit" href="{{ url('telecharger/') . '/' . ($piece->id) }}">Télécharger</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

    @auth
        @if($annonce->auteur_id === auth()->user()->id && in_array($annonce->statut, ['brouillon', 'rejettee']))
            <div class="carte">
                <form method="POST" action="{{ url('annonces') . '/' . ($annonce->id) . '/soumettre' }}">
                    @csrf
                    <button class="bouton bouton-vert" type="submit">Soumettre à validation (UC08)</button>
                    <span class="petit">Le représentant décidera de la publication.</span>
                </form>
            </div>
        @endif
    @endauth
@endsection
