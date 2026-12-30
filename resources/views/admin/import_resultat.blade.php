@extends('layout')

@section('titre', 'Import terminé')

@section('contenu')
    <h1>Import terminé</h1>
    <p class="sous-titre">UC12 — Étape 5 : {{ count($crees) }} compte(s) créé(s), tous inactifs.</p>

    @if(count($classesManquantes) > 0)
        <div class="message alerte">
            <strong>Classes inconnues :</strong> {{ implode(', ', $classesManquantes) }}.
            Ces étudiants sont créés sans classe (à corriger ensuite dans « Comptes »).
        </div>
    @endif

    <div class="carte">
        <h2 style="margin-top:0">Comptes créés</h2>
        <p>
            Les comptes ci-dessous sont <strong>inactifs</strong>. Chacun s'activera seul :
            il ouvre <strong>« Activer mon compte »</strong>, saisit son matricule et son adresse
            e-mail, puis le code reçu dans sa boîte mail (UC01).
        </p>
        <div class="scroll-x"><table>
            <thead>
                <tr><th>Matricule</th><th>Nom</th><th>E-mail</th><th>Rôle</th></tr>
            </thead>
            <tbody>
                @foreach($crees as $compte)
                    <tr>
                        <td>{{ $compte['matricule'] }}</td>
                        <td>{{ $compte['nom'] }}</td>
                        <td>{{ $compte['email'] }}</td>
                        <td><strong>{{ \App\Support\ImportEtudiants::ROLES_IMPORT[$compte['role'] ?? 'etudiant'] ?? $compte['role'] }}</strong></td>
                    </tr>
                @endforeach
            </tbody>
        </table></div>
        <p class="petit">
            L'adresse e-mail doit être correcte : c'est elle qui recevra le code d'activation.
            Une adresse manquante ou fausse se corrige dans « Comptes ».
        </p>
    </div>

    <p>
        <a class="bouton" href="{{ url('admin/comptes') }}">Gérer les comptes</a>
        <a class="bouton bouton-secondaire" href="{{ url('admin/import') }}">Nouvel import</a>
    </p>
@endsection
