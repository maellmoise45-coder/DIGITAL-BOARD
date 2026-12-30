@extends('layout')

@section('titre', 'Nouvelle annonce')

@section('contenu')
    <h1>Nouvelle annonce</h1>
    <p class="sous-titre">UC07 — Rédiger · UC14 — Cibler · UC15 — Pièces jointes</p>

    <form method="POST" action="{{ url('annonces') }}" enctype="multipart/form-data">
        @csrf

        <div class="carte">
            {{-- Etape 10 : plus de champ « Titre » — le titre est genere automatiquement
                 a partir du contenu du communiqué. --}}

            <label for="categorie">Catégorie</label>
            <select id="categorie" name="categorie" required>
                <option value="">— Choisir —</option>
                @foreach($categories as $cle => $info)
                    <option value="{{ $cle }}" @selected(old('categorie') === $cle)>
                        {{ $info['libelle'] }}
                    </option>
                @endforeach
            </select>
            @error('categorie')<div class="champ-erreur">{{ $message }}</div>@enderror

            <label for="contenu">Contenu</label>
            <textarea id="contenu" name="contenu" required>{{ old('contenu') }}</textarea>
            @error('contenu')<div class="champ-erreur">{{ $message }}</div>@enderror

            <label for="pieces">Pièces jointes — PDF, Word (docx), Excel (xlsx), PowerPoint (pptx), photos, 10 Mo max. par fichier</label>
            <input type="file" id="pieces" name="pieces[]" multiple
                   accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.png,.jpg,.jpeg,.gif,.webp,.txt,.csv">
            @error('pieces')<div class="champ-erreur">{{ $message }}</div>@enderror
            @error('pieces.*')<div class="champ-erreur">{{ $message }}</div>@enderror
        </div>

        <div class="carte">
            <h2 style="margin-top:0">Cible de l'annonce (UC14)</h2>
            @error('cible')<div class="message erreur">{{ $message }}</div>@enderror

            <fieldset>
                <legend>Destinataires</legend>

                @if(auth()->user()->estEnseignant())
                    <div class="encart" style="background:#eef4ff;border-left:4px solid #2f5496;padding:10px 14px;border-radius:6px;margin-bottom:12px">
                        <strong>Enseignant :</strong> vous ne ciblez que des <strong>classes précises</strong> —
                        jamais toute l'école, un niveau ou une filière (règle de l'étape 7).
                    </div>

                    {{-- Etape 7 : classes groupees par niveau, cases a cocher --}}
                    <div id="bloc-cibles" class="ligne">
                        @foreach($classes->groupBy('niveau') as $n => $liste)
                            <div class="groupe-niveau">
                                <strong>Niveau {{ $n }}</strong>
                                <div class="classes">
                                    @foreach($liste as $classe)
                                        <label class="case">
                                            <input type="checkbox" name="classes[]" value="{{ $classe->nom }}"
                                                   @checked(in_array($classe->nom, (array) old('classes', [])))>
                                            {{ $classe->nom }}
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="petit">Cochez au moins une classe (obligatoire).</div>
                @else
                    {{-- Etape 10 : « Tout l'établissement » coche -> les choix
                         niveau et classe se ferment (bloc masque et vide). --}}
                    <label class="case">
                        <input type="checkbox" name="cible_ecole" id="cible_ecole" value="1" @checked(old('cible_ecole'))>
                        Tout l'établissement
                    </label>

                    {{-- Classes groupees par niveau : cocher « Niveau X » ouvre ses classes (style v4) --}}
                    <div id="bloc-cibles" class="ligne">
                        @foreach($classes->groupBy('niveau') as $n => $liste)
                            <div class="groupe-niveau">
                                <label class="case">
                                    <input type="checkbox" class="niveau" name="niveaux[]" value="{{ $n }}"
                                           @checked(in_array($n, (array) old('niveaux', [])))>
                                    <strong>Niveau {{ $n }}</strong>
                                </label>
                                <div class="classes">
                                    @foreach($liste as $classe)
                                        <label class="case">
                                            <input type="checkbox" name="classes[]" value="{{ $classe->nom }}"
                                                   @checked(in_array($classe->nom, (array) old('classes', [])))>
                                            {{ $classe->nom }}
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </fieldset>
        </div>

        <div class="carte">
            <h2 style="margin-top:0">Mode de diffusion</h2>
            @error('action')<div class="message erreur">{{ $message }}</div>@enderror

            @if(auth()->user()->estPresident())
                {{-- Etape 5 : le president passe toujours par la validation --}}
                <p class="encart" style="background:#eef4ff;border-left:4px solid #2f5496;padding:10px 14px;border-radius:6px;margin:0 0 12px">
                    Votre communiqué sera <strong>soumis à la validation</strong> d'un administrateur.
                    Vous recevrez une notification à chaque changement de statut :
                    <strong>en attente</strong> → <strong>validé</strong> (publié) ou <strong>rejeté</strong>
                    (avec le motif).
                </p>
                <input type="hidden" name="action" value="soumise">
                <div>
                    <button class="bouton" type="submit">Soumettre le communiqué</button>
                    <a class="bouton bouton-secondaire" href="{{ url('mes-annonces') }}">Annuler</a>
                </div>
            @elseif(auth()->user()->peutPublierDirectement())
                {{-- Etape 6 : l'administrateur publie directement --}}
                <label class="case">
                    <input type="radio" name="action" value="publiee" @checked(old('action', 'publiee') === 'publiee')>
                    <strong>Publier directement</strong> — visible immédiatement par les destinataires.
                </label>

                <label class="case">
                    <input type="radio" name="action" value="soumise" @checked(old('action') === 'soumise')>
                    <strong>Soumettre à validation</strong> — si vous préférez qu'un autre
                    administrateur relise avant publication.
                </label>

                <label class="case">
                    <input type="radio" name="action" value="brouillon" @checked(old('action') === 'brouillon')>
                    <strong>Enregistrer comme brouillon</strong> — reprise plus tard.
                </label>

                <div style="margin-top:14px">
                    <button class="bouton" type="submit">Enregistrer l'annonce</button>
                    <a class="bouton bouton-secondaire" href="{{ url('mes-annonces') }}">Annuler</a>
                </div>
            @else
                {{-- Etape 7 : l'enseignant soumet a validation --}}
                <label class="case">
                    <input type="radio" name="action" value="soumise" @checked(old('action', 'soumise') === 'soumise')>
                    <strong>Soumettre à validation</strong> — un administrateur validera ou rejettera (UC08 / UC09).
                </label>

                <label class="case">
                    <input type="radio" name="action" value="brouillon" @checked(old('action') === 'brouillon')>
                    <strong>Enregistrer comme brouillon</strong> — reprise plus tard.
                </label>

                <div style="margin-top:14px">
                    <button class="bouton" type="submit">Enregistrer l'annonce</button>
                    <a class="bouton bouton-secondaire" href="{{ url('mes-annonces') }}">Annuler</a>
                </div>
            @endif
        </div>
    </form>

    <div class="note">
        <strong>Rappel :</strong> les communiqués du président et des enseignants passent toujours
        par la validation ; l'administrateur publie directement s'il le souhaite.
    </div>

    <script>
    /* Etape 10 + style v4 :
       - « Tout l'établissement » coche -> les choix niveau et classe se ferment ;
       - cocher « Niveau X » ouvre (replie sinon) les classes de ce niveau. */
    (function () {
        var ecole = document.getElementById('cible_ecole');
        var bloc  = document.getElementById('bloc-cibles');
        if (!bloc) return;
        var prof = @json(auth()->user()->estEnseignant());

        function appliquer() {
            var masque = ecole && ecole.checked;
            bloc.style.display = masque ? 'none' : '';
            if (masque) {
                bloc.querySelectorAll('input[type=checkbox]').forEach(function (c) { c.checked = false; });
            }
            bloc.querySelectorAll('.groupe-niveau').forEach(function (g) {
                var niv  = g.querySelector('.niveau');
                var clss = g.querySelector('.classes');
                if (!clss) return;
                var choisie = Array.prototype.some.call(clss.querySelectorAll('input'), function (i) { return i.checked; });
                clss.style.display = (prof || !niv || niv.checked || choisie) ? '' : 'none';
            });
        }

        if (ecole) ecole.addEventListener('change', appliquer);
        bloc.addEventListener('change', appliquer);
        appliquer();
    })();
    </script>
@endsection
