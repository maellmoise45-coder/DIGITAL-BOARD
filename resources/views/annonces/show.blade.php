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
            @unless(auth()->user()?->estEtudiant())
                Cible : <strong>{{ $annonce->cibleLisible() }}</strong>
            @endunless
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
            <div class="scroll-x"><table>
                <thead>
                    <tr><th>Fichier</th><th>Taille</th><th>Type</th><th></th></tr>
                </thead>
                <tbody>
                    @foreach($annonce->pieces as $piece)
                        <tr>
                            <td>{{ $piece->nom_original }}</td>
                            <td>{{ $piece->tailleLisible() }}</td>
                            <td>{{ $piece->mime ?? '—' }}</td>
                            <td style="white-space:nowrap">
                                @if($piece->mime && str_starts_with($piece->mime, 'image/'))
                                    <a class="bouton bouton-petit" target="_blank" rel="noopener"
                                       href="{{ url('voir/') . '/' . ($piece->id) }}">👁 Voir l'image</a>
                                @else
                                    <a class="bouton bouton-petit" target="_blank" rel="noopener"
                                       href="{{ url('voir/') . '/' . ($piece->id) }}">👁 Ouvrir</a>
                                @endif
                                <a class="bouton bouton-secondaire bouton-petit"
                                   href="{{ url('telecharger/') . '/' . ($piece->id) }}">⬇ Télécharger</a>
                            </td>
                        </tr>
                        @if($piece->mime && str_starts_with($piece->mime, 'image/'))
                            <tr>
                                <td colspan="4" style="text-align:center;background:#fafbfc">
                                    <a target="_blank" rel="noopener" href="{{ url('voir/') . '/' . ($piece->id) }}">
                                        <img src="{{ url('voir/') . '/' . ($piece->id) }}"
                                             alt="{{ $piece->nom_original }}"
                                             style="max-height:220px;max-width:100%;border:1px solid #D9D9D9;border-radius:3px">
                                    </a>
                                </td>
                            </tr>
                        @endif
                    @endforeach
                </tbody>
            </table></div>
            <p class="petit" style="margin-top:8px">
                Cliquez sur <strong>Ouvrir</strong> pour consulter le document à l'écran
                (comme dans une messagerie) : PDF, Word, Excel, PowerPoint et photos.
                <strong>Télécharger</strong> enregistre le fichier sur votre appareil.
            </p>
        @endif
    </div>

    @auth
        @if($annonce->auteur_id === auth()->user()->id && in_array($annonce->statut, ['brouillon', 'rejettee']))
            <div class="carte">
                <form method="POST" action="{{ url('annonces') . '/' . ($annonce->id) . '/soumettre' }}">
                    @csrf
                    <button class="bouton bouton-vert" type="submit">Soumettre à validation (UC08)</button>
                    <span class="petit">Un administrateur décidera de la publication.</span>
                </form>
            </div>
        @endif
    @endauth
@endsection
