@extends('layout')

@section('titre', 'Import de la liste des étudiants')

@section('contenu')
    <h1>Importer la base des étudiants</h1>
    <p class="sous-titre">UC12 — Création des comptes à partir d'un fichier Excel (.xlsx) ou CSV.</p>

    <div class="carte" style="max-width:760px">
        <h2 style="margin-top:0">1. Le fichier (Excel ou CSV)</h2>
        <p>
            Formats acceptés : <strong>.xlsx</strong> (Excel, LibreOffice, Google Sheets
            exporté) ou <strong>.csv</strong> (séparateur virgule, point-virgule ou
            tabulation). Le fichier doit contenir exactement les colonnes suivantes :
        </p>
        <div class="scroll-x"><table>
            <thead><tr><th>Colonne</th><th>Exemple</th></tr></thead>
            <tbody>
                <tr><td><code>matricule</code></td><td>IAI25001</td></tr>
                <tr><td><code>nom</code></td><td>NGUEMA</td></tr>
                <tr><td><code>prenom</code></td><td>Marie</td></tr>
                <tr><td><code>email</code></td><td>marie.nguema@iaicameroun.com</td></tr>
                <tr><td><code>niveau</code></td><td>1</td></tr>
                <tr><td><code>classe</code></td><td>L1A</td></tr>
                <tr><td><code>filiere</code></td><td>Informatique</td></tr>
                <tr><td><code>role</code> <span class="etiquette">optionnelle</span></td><td>etudiant</td></tr>
            </tbody>
        </table></div>
        <p class="petit">
            Une colonne manquante entraîne le refus du fichier ; les doublons de matricule
            sont signalés et ignorés.
        </p>

        <div class="encart" style="background:#eef4ff;border-left:4px solid #2f5496;padding:10px 14px;border-radius:6px;margin-bottom:16px">
            <strong>Colonne « role » — rôles limités :</strong>
            seuls <strong>4 rôles</strong> sont autorisés à l'import
            (jamais super administrateur) :
            <ul style="margin:6px 0 0 18px;padding:0">
                <li><code>etudiant</code> (valeur par défaut) ou <code>president</code>
                    → ligne étudiante : <em>classe + niveau obligatoires</em> ;</li>
                <li><code>enseignant</code> ou <code>administrateur</code> (alias <code>admin</code>)
                    → ligne enseignant : <em>sans classe</em>.</li>
            </ul>
            Toute autre valeur fait échouer la ligne.
        </div>

        <div class="encart" style="background:#eef4ff;border-left:4px solid #2f5496;padding:10px 14px;border-radius:6px;margin-bottom:16px">
            <strong>Fichiers modèles à télécharger :</strong>
            <a href="{{ url('fichiers/L2G_niveau2.xlsx') }}">L2G (niveau 2)</a> ·
            <a href="{{ url('fichiers/L1G_niveau1.xlsx') }}">L1G (niveau 1)</a> ·
            <a href="{{ url('fichiers/Niveau3_GL_SR.xlsx') }}">Niveau 3 (GL et SR)</a> ·
            <a href="{{ url('fichiers/modele_roles.csv') }}">Modèle avec la colonne rôle (CSV)</a>
        </div>

        <form method="POST" action="{{ url('admin/import') }}" enctype="multipart/form-data">
            @csrf
            <label for="fichier">Fichier Excel ou CSV</label>
            <input type="file" id="fichier" name="fichier" accept=".xlsx,.csv,.txt" required>
            @error('fichier')<div class="champ-erreur">{{ $message }}</div>@enderror

            <div style="margin-top:14px">
                <button class="bouton" type="submit">2. Contrôler le fichier</button>
            </div>
        </form>
    </div>

    <div class="note">
        <strong>Ce qui se passe ensuite :</strong> le système affiche le rapport de contrôle
        (lignes valides / lignes erronées), puis vous confirmez. Les comptes sont créés
        <em>inactifs</em>. Chaque étudiant s'activera ensuite avec son matricule, son adresse
        e-mail et le code reçu dans sa boîte mail (voir UC01).
    </div>

    <div class="carte">
        <h2 style="margin-top:0">Les 31 classes de l'école</h2>
        <p class="petit">
            Niveau 1 : L1A–L1H, BA1A–BA1C · Niveau 2 : L2A–L2H, BA2A–BA2C ·
            Niveau 3 : SE3A–SE3C, GL3A–GL3C, BA3A–BA3C.
        </p>
        @if($classes->count())
            <p class="petit">Classes reconnues dans la base : <strong>{{ $classes->count() }}</strong>.</p>
        @endif
    </div>
@endsection
