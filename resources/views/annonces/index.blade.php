@extends('layout')

@section('titre', 'Annonces')

@section('contenu')
    <h1>Annonces du babillard</h1>
    @auth
        <p class="bienvenue">
            Bienvenue, <strong>{{ auth()->user()->nomComplet() }}</strong>
            <span class="badge">{{ auth()->user()->libelleRole() }}</span>
        </p>
    @endauth
    <p class="sous-titre">UC03 — Consultation · UC04 — Recherche et filtrage</p>

    @if(!empty($etudiant))
        {{-- ============================================
             Dashboard etudiant : recherche par mot-cle
             (petite loupe) + annonces regroupees par
             categorie. Une categorie sans info n'apparait
             pas (groupBy ne creerait pas le groupe).
             ============================================ --}}
        <div class="carte">
            <form method="GET" action="{{ url('/') }}" class="recherche-loupe">
                <label for="recherche" class="loupe" aria-label="Rechercher">🔍</label>
                <input type="search" id="recherche" name="recherche"
                       value="{{ $filtres['recherche'] ?? '' }}"
                       placeholder="Rechercher un mot-clé…">
                <button class="bouton" type="submit">Rechercher</button>
                @if(($filtres['recherche'] ?? '') !== '')
                    <a class="bouton bouton-secondaire" href="{{ url('/') }}">✕</a>
                @endif
            </form>
        </div>

        @forelse($groupes as $categorie => $liste)
            @php($nonLus = $liste->reject(fn ($a) => $lus->has($a->id))->count())
            <details class="carte" open>
                <summary>
                    {{ \App\Support\Categorie::libelle($categorie) }}
                    <span class="petit">— {{ $liste->count() }} communiqué(s)</span>
                    @if($nonLus)<span class="compteur" title="non lus">{{ $nonLus }}</span>@endif
                </summary>
                @foreach($liste as $a)
                    <div class="ligne-categorie">
                        <div>
                            <a href="{{ url('annonce/' . $a->id) }}">{{ \Illuminate\Support\Str::limit($a->titre, 110) }}</a>
                            <span class="petit">{{ $a->publiee_le?->format('d/m/Y H:i') }}</span>
                            @unless($lus->has($a->id))<strong class="petit">non lu</strong>@endunless
                            <br>
                            <span class="petit">{{ \Illuminate\Support\Str::limit(strip_tags($a->contenu), 150) }}</span>
                        </div>
                    </div>
                @endforeach
            </details>
        @empty
            <div class="carte">
                <p>
                    @if(($filtres['recherche'] ?? '') !== '')
                        Aucun communiqué ne correspond à « {{ $filtres['recherche'] }} ».
                    @else
                        Aucun communiqué ne correspond à votre profil pour le moment.
                    @endif
                </p>
            </div>
        @endforelse

    @else
    <div class="carte">
        <form method="GET" action="{{ url('/') }}">
            <div class="ligne">
                <div>
                    <label for="recherche">Mot-clé</label>
                    <input type="text" id="recherche" name="recherche"
                           value="{{ $filtres['recherche'] ?? '' }}" placeholder="titre ou contenu…">
                </div>
                <div>
                    <label for="categorie">Catégorie</label>
                    <select id="categorie" name="categorie">
                        <option value="">Toutes</option>
                        @foreach($categories as $cle => $info)
                            <option value="{{ $cle }}" @selected(($filtres['categorie'] ?? '') === $cle)>
                                {{ $info['libelle'] }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="niveau">Niveau</label>
                    <select id="niveau" name="niveau">
                        <option value="">Tous</option>
                        @foreach([1, 2, 3] as $n)
                            <option value="{{ $n }}" @selected(($filtres['niveau'] ?? '') == $n)>Niveau {{ $n }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="classe">Classe</label>
                    <select id="classe" name="classe">
                        <option value="">Toutes</option>
                        @foreach($classes as $classe)
                            <option value="{{ $classe->nom }}" @selected(($filtres['classe'] ?? '') === $classe->nom)>
                                {{ $classe->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div style="margin-top:12px">
                <button class="bouton" type="submit">Rechercher</button>
                <a class="bouton bouton-secondaire" href="{{ url('/') }}">Réinitialiser</a>
            </div>
        </form>
    </div>

    @if($annonces->isEmpty())
        <div class="carte">
            <p>Aucune annonce ne correspond à votre profil pour le moment.</p>
            @guest
                <p class="petit">Connectez-vous pour voir les annonces ciblées sur votre niveau, votre filière ou votre classe.</p>
            @endguest
        </div>
    @endif

    @foreach($annonces as $annonce)
        <div class="carte">
            <div style="display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap;align-items:baseline">
                <h3 style="margin:0">
                    <a href="{{ url('annonce/') . '/' . ($annonce->id) }}">{{ $annonce->titre }}</a>
                </h3>
                <span class="etiquette et-{{ $annonce->statut }}">{{ $annonce->libelleStatut() }}</span>
            </div>

            <p class="petit" style="margin:6px 0 8px">
                <strong>{{ $annonce->libelleCategorie() }}</strong>
                · {{ $annonce->auteur ? $annonce->auteur->libelleRole() : 'Anonyme' }}
                · {{ $annonce->publiee_le?->format('d/m/Y à H:i') ?? $annonce->created_at->format('d/m/Y') }}
                @unless(auth()->user()?->estEtudiant())
                    · Cible : {{ $annonce->cibleLisible() }}
                @endunless
                @if($annonce->pieces->count())
                    · {{ $annonce->pieces->count() }} pièce(s) jointe(s)
                @endif
            </p>

            <p style="margin:0">{{ \Illuminate\Support\Str::limit(strip_tags($annonce->contenu), 240) }}</p>
            <p style="margin:8px 0 0"><a href="{{ url('annonce/') . '/' . ($annonce->id) }}">Lire la suite →</a></p>
        </div>
    @endforeach

    <div class="pagination">
        {{ $annonces->links() }}
    </div>
    @endif {{-- fin branche non-etudiant --}}
@endsection
