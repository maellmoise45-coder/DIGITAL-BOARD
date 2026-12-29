# DIGITAL-BOARD — Babillard virtuel de l'IAI Yaoundé

Application web (PHP · Laravel · MySQL) qui remplace le babillard papier de
l'**Institut Africain d'Informatique (IAI)** de Yaoundé : les annonces sont rédigées,
validées puis publiées, et chaque étudiant les reçoit **sur son écran** — même avec
l'application fermée.

> Projet d'analyse et de conception. Toutes les données sont **fictives** (démonstration).

---

## 🌐 Application en ligne

| | |
|---|---|
| **Adresse** | **https://digitalelect.alwaysdata.net/board/** |
| Hébergeur | AlwaysData (plan Free) — PHP 8.4 · MariaDB · HTTPS Let's Encrypt |
| Base | `digitalelect_babillard` (15 tables, 46 comptes, 12 annonces) |
| Compte admin | `ADMIN01` / `password123` |
| Emplacement serveur | `/home/digitalelect/board/` (à côté de Digital-Elect, qui n'est pas touché) |

> Le site s'ouvre aussi sur **http://** : il est **redirigé automatiquement vers https://**
> (obligatoire pour les notifications push).

---

## Fonctionnalités

| Domaine | Ce qui est fait |
|---|---|
| **Comptes** | activation par code (UC01), connexion (UC02), « rester connecté », rôles : admin, représentant, DAA, responsable de niveau, enseignant, président, étudiant |
| **Annonces** | rédaction, brouillon, modification, pièce jointes, ciblage (école / classe / niveau / filière) |
| **Validation** | validation **obligatoire** ou publication **directe** selon la catégorie (UC09), rejet motivé, délégation du représentant (UC11) |
| **Gestion** | import de la base des étudiants en **Excel (.xlsx) ou CSV** (UC12), comptes et rôles (UC13), messages au président |
| **Ergonomie** | assistant d'installation (téléphone / bureau), notifications **push** même application fermée, sonnerie, PWA installable, adapté aux mobiles |

---

## 1. Installation locale (XAMPP)

```bat
:: 1. copier ce dossier dans
C:\xampp\htdocs\babillard

:: 2. creer la base « babillard » puis importer le fichier fourni
::    (phpMyAdmin > Importer > base_babillard.sql)

:: 3. verifier .env  (DB_DATABASE, DB_USERNAME, DB_PASSWORD, APP_URL)

:: 4. lier le dossier de stockage
C:\xampp\php\php.exe artisan storage:link

:: 5. demarrer Apache + MySQL, puis ouvrir
http://127.0.0.1/babillard/
```

> **Important** : utilisez `127.0.0.1` et non `localhost` — certains navigateurs
> bloquent les notifications sur `localhost`.

> **Si vous clonez le projet depuis GitHub** : le dossier `vendor` n'est pas versionné
> (trop lourd). Installez les paquets une fois :
> `C:\xampp\php\php.exe composer.phar install --no-dev` puis `php artisan key:generate`
> si `.env` est absent.

Détails complets : [`LISTE_COMPTES_TESTS.md`](LISTE_COMPTES_TESTS.md) et
`GUIDE_INSTALLATION.md` (livrés à côté du projet).

---

## 2. Comptes de test

| Catégorie | Identifiants | Mot de passe |
|---|---|---|
| Personnel (6 rôles) | `ADMIN01` `REP01` `DAA01` `RESP02` `ENS01` `PRES01` | `password123` |
| Étudiants actifs (10) | `IAI25001` … `IAI25037` (voir la liste) | `password123`, sauf `IAI25001` → `motdepasse123` |
| Étudiants inactifs (30) | `IAI25006` … `IAI25040` | connexion **refusée** (test de l'activation UC01) |

Liste complète et détaillée : **[`LISTE_COMPTES_TESTS.md`](LISTE_COMPTES_TESTS.md)**.

---

## 3. Comment l'administrateur crée les comptes

Se connecter avec **`ADMIN01` / `password123`**, puis **trois méthodes** :

### Méthode 1 — Import d'une liste (Excel ou CSV) : la plus rapide

1. Menu **« Import Excel/CSV »** → choisir le fichier (`.xlsx` ou `.csv`).
2. **« 2. Contrôler le fichier »** : l'application affiche un rapport
   (lignes valides / lignes en erreur : doublons, matricule, e-mail…).
3. **« 4. Confirmer et créer les comptes »** : les comptes sont créés **inactifs**,
   chacun avec son **code d'activation**.

Le fichier doit contenir les colonnes :
`matricule, nom, prenom, email, niveau, classe, filiere`.

### Méthode 2 — Par commande (automatique)

```bat
php artisan etudiants:importer "C:\listes\L2G_niveau2.xlsx"           :: analyse
php artisan etudiants:importer "C:\listes\L2G_niveau2.xlsx" --creer   :: creation
```

### Méthode 3 — Un compte à la fois

Menu **« Comptes »** → chercher l'étudiant, puis agir sur la ligne :

| Bouton | Action |
|---|---|
| **Rôle** | attribuer un rôle (étudiant, enseignant, représentant, DAA…) |
| **Activer / Désactiver** | ouvrir ou fermer l'accès ; à l'activation, mot de passe temporaire `password123` |
| **Nouveau code** | générer un code d'activation valable 7 jours (à donner à l'étudiant, **UC01**) |
| **Mot de passe** | réinitialiser le mot de passe |

> Un compte créé par import ou par l'admin est **inactif** : l'étudiant termine lui-même
> (UC01) avec son matricule, sa date de naissance et le code reçu.

---

## 4. Mise à jour de la base depuis Excel

Voir la section 5 de `GUIDE_INSTALLATION.md` : interface, commande artisan, ou
**tâche cron AlwaysData** (import automatique la nuit). Les modèles de listes sont dans
`outils/` (`L2G_niveau2.xlsx`, `L1G_niveau1.xlsx`, `Niveau3_GL_SR.xlsx`) et se
régénèrent avec `php outils/genere_listes.php`.

---

## 5. Notifications push (même application fermée)

1. L'utilisateur clique sur **« 🔔 Activer les notifications »** et autorise.
2. Son abonnement est enregistré dans la table `push_subscriptions`.
3. À chaque annonce publiée, `App\Support\EnvoiPush` prévient tous les abonnés.
4. La notification s'affiche sur l'écran ; un clic ouvre l'annonce.

**Conditions** : HTTPS obligatoire en production, et conserver les clés
`VAPID_PUBLIC_KEY` / `VAPID_PRIVATE_KEY` du fichier `.env`.

---

## 6. Déploiement sur AlwaysData — FAIT ✅

Le site est **déjà en ligne** : https://digitalelect.alwaysdata.net/board/

**Configuration retenue** (à reprendre pour un re-déploiement) :

| Élément | Valeur |
|---|---|
| Site | `digitalelect.alwaysdata.net/board` (site #1126970, PHP 8.4) |
| Racine web | `/home/digitalelect/board/public/` |
| Base MySQL | `digitalelect_babillard` @ `mysql-digitalelect.alwaysdata.net` |
| Utilisateur MySQL | `digitalelect` |
| SSH | `ssh-digitalelect.alwaysdata.net`, utilisateur `digitalelect` |
| HTTPS | Let's Encrypt, **forcé** (redirige le http vers https) |

**Étapes suivies** (à refaire tel quel si besoin) :

```bash
# 1. déposer le code (SANS vendor : le réseau local est lent)
#    pscp app_light.zip digitalelect@ssh-digitalelect.alwaysdata.net:~/app_light.zip
unzip -q app_light.zip -d /home/digitalelect/board

# 2. dépendances installées SUR LE SERVEUR (rapide)
cd /home/digitalelect/board
composer config -g repos.packagist composer https://repo.packagist.org
rm -f composer.lock                       # le lock pointait vers un miroir chinois
composer install --no-dev --optimize-autoloader --no-interaction --no-scripts

# 3. stockage + cache
mkdir -p storage/framework/{sessions,views,cache/data} storage/logs storage/app/public
php artisan storage:link --force
php artisan config:clear && php artisan route:clear && php artisan view:clear

# 4. base de données
MYSQL_PWD=*** mysql -h mysql-digitalelect.alwaysdata.net -u digitalelect \
     digitalelect_babillard < base_babillard.sql
```

> ⚠️ **Piège rencontré** : le miroir Composer Tencent
> (`mirrors.cloud.tencent.com`) était écrit dans `composer.json` **et** dans
> `composer.lock` → les paquets ne se téléchargeaient pas depuis AlwaysData.
> Corrigé : le miroir n'est plus dans le projet.

**Facultatif** : planifier `php artisan etudiants:importer ... --creer --silencieux`
dans « Tâches cron » du panneau pour mettre à jour les listes automatiquement.

---

## 7. Mettre le projet à jour sur GitHub

```bat
cd C:\xampp\htdocs\babillard

git add .
git commit -m "Description du changement"

git push origin main
```

La première fois seulement (création du dépôt sur github.com → *New repository*,
sans README) :

```bat
cd C:\xampp\htdocs\babillard
git init
git remote add origin https://github.com/VOTRE-COMME/DIGITAL-BOARD.git
git add .
git commit -m "Version initiale"
git push -u origin main
```

---

## Structure du projet

```
app/Http/Controllers/     7 contrôleurs  (Auth, Annonce, Validation, Admin, Contact, Abonnement)
app/Models/               7 modèles      (User, Annonce, Ciblage, PieceJointe, Contact, Classe, PushSubscription)
app/Support/              Categorie, EnvoiPush, ImportEtudiants
app/Console/Commands/     etudiants:importer
resources/views/          17 vues blade (layout, installation, admin, validation, …)
public/                   index.php, sw.js, manifest.json, icones/, fichiers/
routes/web.php            33 routes (UC01 → UC15 + notifications)
outils/                   générateurs des fichiers Excel des listes
```

**Auteur du projet :** MOISE — *Institut Africain d'Informatique (IAI), Yaoundé.*
Paul Biya Technological Centre of Excellence, P.O. Box 13719 Yaoundé,
tél. (237) 227 29 958, www.iaicameroun.com.
