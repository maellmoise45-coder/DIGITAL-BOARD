@extends('layout')

@section('titre', 'Rapport de contrôle')

@section('contenu')
    <h1>Rapport de contrôle du fichier</h1>
    <p class="sous-titre">UC12 — Étape 3 : {{ $total }} ligne(s) lue(s), {{ count($valides) }} valide(s),
        {{ count($erreurs) }} erronée(s).</p>

    @if(count($valides) > 0)
        <div class="carte">
            <h2 style="margin-top:0">Lignes valides ({{ count($valides) }})</h2>
            <div class="scroll-x"><table>
                <thead>
                    <tr><th>#</th><th>Matricule</th><th>Nom</th><th>Prénom</th><th>E-mail</th><th>Rôle</th><th>Niveau</th><th>Classe</th><th>Filière</th></tr>
                </thead>
                <tbody>
                    @foreach($valides as $i => $ligne)
                        <tr>
                            <td>{{ $i + 2 }}</td>
                            <td>{{ $ligne['matricule'] }}</td>
                            <td>{{ $ligne['nom'] }}</td>
                            <td>{{ $ligne['prenom'] }}</td>
                            <td>{{ $ligne['email'] }}</td>
                            <td><strong>{{ \App\Support\ImportEtudiants::ROLES_IMPORT[$ligne['role'] ?? 'etudiant'] ?? $ligne['role'] }}</strong></td>
                            <td>{{ $ligne['niveau'] ?? '—' }}</td>
                            <td>{{ $ligne['classe'] ?? '—' }}</td>
                            <td>{{ $ligne['filiere'] ?? '—' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table></div>
        </div>
    @endif

    @if(count($erreurs) > 0)
        <div class="carte">
            <h2 style="margin-top:0">Lignes erronées ({{ count($erreurs) }})</h2>
            <div class="scroll-x"><table>
                <thead><tr><th>Ligne</th><th>Matricule</th><th>Problème</th></tr></thead>
                <tbody>
                    @foreach($erreurs as $erreur)
                        <tr>
                            <td>{{ $erreur['ligne'] }}</td>
                            <td>{{ $erreur['matricule'] }}</td>
                            <td>{{ $erreur['message'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table></div>
            <p class="petit">Ces lignes seront ignorées lors de l'import.</p>
        </div>
    @endif

    <div class="carte">
        @if(count($valides) === 0)
            <p><strong>Aucune ligne valide :</strong> rien à importer.</p>
            <a class="bouton bouton-secondaire" href="{{ url('admin/import') }}">Reprendre</a>
        @else
            <form method="POST" action="{{ url('admin/import/confirmer') }}">
                @csrf
                <button class="bouton bouton-vert" type="submit">
                    4. Confirmer et créer {{ count($valides) }} compte(s) inactif(s)
                </button>
                <a class="bouton bouton-secondaire" href="{{ url('admin/import') }}">Annuler</a>
            </form>
            <p class="petit" style="margin-bottom:0">
                Les comptes créés devront être activés par l'étudiant avec son matricule,
                son adresse e-mail et le code reçu dans sa boîte mail (UC01).
            </p>
        @endif
    </div>
@endsection
