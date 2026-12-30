@extends('layout')

@section('titre', 'Bienvenue')

@section('contenu')
    <h1>Bienvenue sur DIGITAL-BOARD</h1>
    <p class="sous-titre">
        Le babillard virtuel de l'Institut Africain d'Informatique (IAI) — Yaoundé.
    </p>

    <div class="carte" style="border-top:4px solid var(--bleu-fonce)">
        <h2 style="margin-top:0">À quoi sert cette application ?</h2>
        <p>
            DIGITAL-BOARD remplace le babillard en papier : les communiqués de l'école
            (examens, frais, changements de salle, absences, rappels…) y sont publiés
            et <strong>chaque membre de la communauté ne voit que ce qui le concerne</strong>.
        </p>
        <p class="note">
            <strong>Les communiqués ne sont pas publics.</strong> Seules les personnes
            disposant d'un compte activé peuvent les consulter : c'est pour cela que
            cette page d'accueil explique le fonctionnement au lieu d'afficher les annonces.
        </p>
    </div>

    <div class="carte">
        <h2 style="margin-top:0">Comment ça marche ?</h2>
        <ol style="padding-left:20px;line-height:1.9">
            <li><strong>Votre compte est créé</strong> par l'administration de l'école
                (matricule et adresse email).</li>
            <li><strong>Vous activez votre compte</strong> : un code est envoyé à votre
                adresse email, vous le saisissez puis vous choisissez votre mot de passe.</li>
            <li><strong>Vous vous connectez</strong> avec votre matricule et votre mot de passe.</li>
            <li><strong>Vous recevez les informations qui vous concernent</strong>,
                classées par catégorie, avec une notification à chaque nouveau communiqué.</li>
        </ol>
        <p style="margin-bottom:0">
            <a class="bouton" href="{{ url('connexion') }}">Se connecter</a>
            <a class="bouton bouton-secondaire" href="{{ url('activation') }}">Activer mon compte</a>
        </p>
    </div>

    <div class="carte">
        <h2 style="margin-top:0">Les 5 rôles de l'application</h2>
        <table>
            <thead>
                <tr>
                    <th>Rôle</th>
                    <th>Ce qu'il peut faire</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>Super administrateur</strong></td>
                    <td>Crée les comptes (ou importe un fichier Excel/CSV), gère les rôles,
                        publie et valide les communiqués.</td>
                </tr>
                <tr>
                    <td><strong>Président des étudiants</strong></td>
                    <td>Rédige des communiqués qui passent <em>toujours</em> par la validation
                        d'un administrateur, et suit le statut de ses envois.</td>
                </tr>
                <tr>
                    <td><strong>Administrateur</strong></td>
                    <td>Publie directement, valide ou rejette les communiqués soumis
                        (avec un motif), consulte les messages en attente.</td>
                </tr>
                <tr>
                    <td><strong>Enseignant</strong></td>
                    <td>Rédige des communiqués réservés à des <strong>classes précises</strong>
                        (jamais tout un niveau), soumis à validation.</td>
                </tr>
                <tr>
                    <td><strong>Étudiant</strong></td>
                    <td>Consulte et télécharge les communiqués qui le concernent,
                        reçoit les notifications. Aucune autre action.</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="carte">
        <h2 style="margin-top:0">Ce que vous trouverez une fois connecté</h2>
        <ul style="padding-left:20px;line-height:1.9">
            <li>Un <strong>tableau de bord</strong> avec la bienvenue et votre rôle ;</li>
            <li>Les communiqués <strong>regroupés par catégorie</strong> (une catégorie
                sans information n'apparaît pas) ;</li>
            <li>Une <strong>recherche par mot-clé</strong> et des <strong>archives</strong>
                des annonces rangées ;</li>
            <li>Une <strong>cloche de notification</strong> : activation/désacivation à
                volonté et <strong>badge vert</strong> du nombre de communiqués non lus ;</li>
            <li>Des <strong>pièces jointes téléchargeables</strong> : PDF, Word, Excel,
                PowerPoint, photos ;</li>
            <li>L'<strong>installation sur téléphone</strong> (application installable).</li>
        </ul>
        <p style="margin-bottom:0">
            <a class="bouton" href="{{ url('connexion') }}">Entrer sur le babillard →</a>
        </p>
    </div>
@endsection
