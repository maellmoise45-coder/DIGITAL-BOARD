@extends('layout')

@section('titre', 'Communiqués')

@section('contenu')
    <h1>Communiqués</h1>
    <p class="sous-titre">Les communiqués publiés, groupés par catégorie — ouvrez pour voir le détail.</p>

    {{-- Groupe par categorie avec pastille verte des non-lus (style v4) --}}
    @forelse($groupes as $categorie => $liste)
        @php($nonLus = $liste->reject(fn ($a) => $lus->has($a->id))->count())
        <details class="carte">
            <summary>{{ \App\Support\Categorie::libelle($categorie) }}
                @if($nonLus)<span class="compteur" title="non lus">{{ $nonLus }}</span>@endif
            </summary>
            @foreach($liste as $a)
                <p>
                    <a href="{{ url('annonce/' . $a->id) }}">{{ \Illuminate\Support\Str::limit($a->titre, 90) }}</a>
                    <span class="petit">{{ $a->publiee_le?->format('d/m/Y H:i') }}</span>
                    @unless($lus->has($a->id))<strong class="petit">non lu</strong>@endunless
                </p>
            @endforeach
        </details>
    @empty
        <div class="carte"><p>Aucun communiqué publié pour le moment.</p></div>
    @endforelse

    <h2>Mes envois et leur statut</h2>
    <p class="sous-titre">Suivi de vos publications : brouillons, communiqués soumis, publiés ou rejetés.</p>

    @auth
        @if(auth()->user()->peutRediger())
            <p><a class="bouton" href="{{ url('annonces/nouvelle') }}">+ Nouvelle annonce</a></p>
        @endif
    @endauth

    @if($annonces->isEmpty())
        <div class="carte"><p>Vous n'avez pas encore rédigé d'annonce.</p></div>
    @else
        <div class="scroll-x"><table>
            <thead>
                <tr>
                    <th>Titre</th>
                    <th>Catégorie</th>
                    <th>Cible</th>
                    <th>Statut</th>
                    <th>Dates</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($annonces as $annonce)
                    <tr>
                        <td><a href="{{ url('annonce/') . '/' . ($annonce->id) }}">{{ $annonce->titre }}</a></td>
                        <td>{{ $annonce->libelleCategorie() }}</td>
                        <td>{{ $annonce->cibleLisible() }}</td>
                        <td>
                            <span class="etiquette et-{{ $annonce->statut }}">{{ $annonce->libelleStatut() }}</span>
                            @if($annonce->statut === 'rejettee' && $annonce->motif_rejet)
                                <div class="petit">Motif : {{ $annonce->motif_rejet }}</div>
                            @endif
                            @if($annonce->statut === 'soumise' && $annonce->valideur_id)
                                <div class="petit">Vu par {{ $annonce->valideur?->nomComplet() }}</div>
                            @endif
                        </td>
                        <td class="petit">
                            @if($annonce->soumise_le) Soumise le {{ $annonce->soumise_le->format('d/m/Y H:i') }}<br>@endif
                            @if($annonce->publiee_le) Publiée le {{ $annonce->publiee_le->format('d/m/Y H:i') }}<br>@endif
                            @if($annonce->traitee_le) Traitée le {{ $annonce->traitee_le->format('d/m/Y H:i') }}@endif
                        </td>
                        <td>
                            @if(in_array($annonce->statut, ['brouillon', 'rejettee']))
                                <form method="POST" action="{{ url('annonces') . '/' . ($annonce->id) . '/soumettre' }}" style="display:inline">
                                    @csrf
                                    <button class="bouton bouton-vert bouton-petit" type="submit">Soumettre (UC08)</button>
                                </form>
                            @else
                                <a class="bouton bouton-secondaire bouton-petit" href="{{ url('annonce/') . '/' . ($annonce->id) }}">Voir</a>
                            @endif

                            @if($annonce->statut === 'publiee')
                                @if($annonce->estArchivee())
                                    <form method="POST" action="{{ url('annonces') . '/' . ($annonce->id) . '/desarchiver' }}" style="display:inline">
                                        @csrf
                                        <button class="bouton bouton-vert bouton-petit" type="submit" title="Remettre sur le babillard">↩ Remettre</button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ url('annonces') . '/' . ($annonce->id) . '/archiver'" style="display:inline">
                                        @csrf
                                        <button class="bouton bouton-petit" type="submit" title="Ranger dans les archives (reste consultable)">📦 Archiver</button>
                                    </form>
                                @endif
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table></div>
    @endif
@endsection
