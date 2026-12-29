@extends('layout')

@section('titre', 'Nouvelle annonce')

@section('contenu')
    <h1>Nouvelle annonce</h1>
    <p class="sous-titre">UC07 — Rédiger · UC14 — Cibler · UC15 — Pièces jointes</p>

    <form method="POST" action="{{ url('annonces') }}" enctype="multipart/form-data">
        @csrf

        <div class="carte">
            <label for="titre">Titre</label>
            <input type="text" id="titre" name="titre" value="{{ old('titre') }}"
                   maxlength="150" required placeholder="Ex. Calendrier des examens du semestre">
            @error('titre')<div class="champ-erreur">{{ $message }}</div>@enderror

            <label for="categorie">Catégorie</label>
            <select id="categorie" name="categorie" required>
                <option value="">— Choisir —</option>
                @foreach($categories as $cle => $info)
                    <option value="{{ $cle }}" @selected(old('categorie') === $cle)>
                        {{ $info['libelle'] }}
                        ({{ $info['validation'] ? 'validation obligatoire' : 'publication directe' }})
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

                <label class="case">
                    <input type="checkbox" name="cible_ecole" value="1" @checked(old('cible_ecole'))>
                    Toute l'école
                </label>
                <label class="case">
                    <input type="checkbox" name="cible_personnel" value="1" @checked(old('cible_personnel'))>
                    Personnel uniquement (enseignants et administration)
                </label>

                <div class="ligne" style="margin-top:10px">
                    <div>
                        <strong>Niveaux</strong>
                        @foreach($niveaux as $n)
                            <label class="case">
                                <input type="checkbox" name="niveaux[]" value="{{ $n }}"
                                       @checked(in_array($n, (array) old('niveaux', [])))>
                                Niveau {{ $n }}
                            </label>
                        @endforeach
                    </div>
                    <div>
                        <strong>Filières</strong>
                        @foreach($filieres as $f)
                            <label class="case">
                                <input type="checkbox" name="filieres[]" value="{{ $f }}"
                                       @checked(in_array($f, (array) old('filieres', [])))>
                                {{ $f }}
                            </label>
                        @endforeach
                    </div>
                </div>

                <div style="margin-top:10px">
                    <strong>Classes</strong>
                    <select name="classes[]" multiple size="8">
                        @foreach($classes as $classe)
                            <option value="{{ $classe->nom }}"
                                @selected(in_array($classe->nom, (array) old('classes', [])))>
                                {{ $classe->nom }} — niveau {{ $classe->niveau }} — {{ $classe->filiere }}
                            </option>
                        @endforeach
                    </select>
                    <div class="petit">Maintenez Ctrl (ou Cmd) pour sélectionner plusieurs classes.</div>
                </div>
            </fieldset>
        </div>

        <div class="carte">
            <h2 style="margin-top:0">Mode de diffusion (annexe 2)</h2>
            @error('action')<div class="message erreur">{{ $message }}</div>@enderror

            <label class="case">
                <input type="radio" name="action" value="soumise" @checked(old('action', 'soumise') === 'soumise')>
                <strong>Soumettre à validation</strong> — le représentant validera ou rejettera (UC08 / UC09).
            </label>

            <label class="case">
                <input type="radio" name="action" value="publiee" @checked(old('action') === 'publiee')>
                <strong>Publier directement</strong> — réservé aux catégories « changement de salle »,
                « absence d'enseignant » et « rappel », pour la DAA et le responsable de niveau (UC10).
            </label>

            <label class="case">
                <input type="radio" name="action" value="brouillon" @checked(old('action') === 'brouillon')>
                <strong>Enregistrer comme brouillon</strong> — reprise plus tard.
            </label>

            <div style="margin-top:14px">
                <button class="bouton" type="submit">Enregistrer l'annonce</button>
                <a class="bouton bouton-secondaire" href="{{ url('mes-annonces') }}">Annuler</a>
            </div>
        </div>
    </form>

    <div class="note">
        <strong>Rappel :</strong> un communiqué officiel, une question de discipline, les frais et le calendrier
        des examens <em>doivent</em> passer par la validation. Les changements de salle, les absences
        d'enseignant et les rappels peuvent être publiés directement.
    </div>
@endsection
