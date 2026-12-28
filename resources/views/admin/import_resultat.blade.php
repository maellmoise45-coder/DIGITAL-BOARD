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
        <h2 style="margin-top:0">Comptes créés et codes d'activation</h2>
        <p>
            Les codes ci-dessous ont été <strong> envoyés par e-mail </strong> aux étudiants.
            En démonstration, ils sont affichés ici : chaque étudiant devra saisir son matricule,
            sa date de naissance et ce code pour activer son compte (UC01).
        </p>
        <table>
            <thead>
                <tr><th>Matricule</th><th>Nom</th><th>E-mail</th><th>Code d'activation</th><th>Validité</th></tr>
            </thead>
            <tbody>
                @foreach($crees as $compte)
                    <tr>
                        <td>{{ $compte['matricule'] }}</td>
                        <td>{{ $compte['nom'] }}</td>
                        <td>{{ $compte['email'] }}</td>
                        <td><strong>{{ $compte['code'] }}</strong></td>
                        <td>7 jours</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <p class="petit">
            Les dates de naissance ne figurant pas dans le fichier CSV, l'administrateur devra les renseigner
            dans « Comptes » avant que les étudiants puissent s'activer (info à compléter selon l'école).
        </p>
    </div>

    <p>
        <a class="bouton" href="{{ url('admin/comptes') }}">Gérer les comptes</a>
        <a class="bouton bouton-secondaire" href="{{ url('admin/import') }}">Nouvel import</a>
    </p>
@endsection
