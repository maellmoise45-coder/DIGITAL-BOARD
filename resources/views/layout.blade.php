<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('titre', 'Babillard virtuel') — DIGITAL-BOARD</title>
<link rel="manifest" href="{{ url('manifest.json') }}">
<meta name="theme-color" content="#2F5496">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="default">
<meta name="apple-mobile-web-app-title" content="DIGITAL-BOARD">
<link rel="icon" href="{{ url('favicon.ico') }}" sizes="any" type="image/x-icon">
<link rel="icon" href="{{ url('icones/icon-192.png') }}" sizes="192x192" type="image/png">
<link rel="apple-touch-icon" href="{{ url('icones/icon-512.png') }}">
<style>
    :root {
        --bleu-fonce: #2F5496;
        --bleu-moyen: #B8CCE4;
        --bleu-clair: #D9E1F2;
        --gris: #D9D9D9;
        --jaune: #FFFFCC;
        --rouge: #C00000;
        --vert: #2E7D32;
    }
    * { box-sizing: border-box; }
    body {
        margin: 0;
        font-family: "Times New Roman", Georgia, serif;
        font-size: 16px;
        color: #1a1a1a;
        background: #f5f6f8;
    }
    a { color: var(--bleu-fonce); }
    header.entete {
        background: var(--bleu-fonce);
        color: #fff;
        padding: 10px 20px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 14px;
    }
    header.entete .logo { font-size: 19px; font-weight: bold; letter-spacing: .5px; display: flex; align-items: center; gap: 9px; }
    header.entete .logo-img { width: 30px; height: 30px; border-radius: 7px; display: block; }
    header.entete nav { display: flex; flex-wrap: wrap; gap: 12px; font-size: 15px; }
    header.entete nav a { color: var(--bleu-clair); text-decoration: none; }
    header.entete nav a:hover { text-decoration: underline; }
    /* Barre deroulante groupant les fonctionnalites par role (etape 12) */
    .menu-deroulant { position: relative; display: inline-block; }
    .menu-deroulant > button {
        background: transparent; border: 1px solid var(--bleu-moyen); color: #fff;
        padding: 6px 12px; border-radius: 3px; cursor: pointer;
        font-family: inherit; font-size: 15px;
    }
    .menu-deroulant > button:hover { background: rgba(255,255,255,.12); }
    .menu-deroulant .panneau {
        display: none; position: absolute; top: calc(100% + 6px); left: 0; z-index: 100;
        background: #fff; border: 1px solid var(--gris); border-radius: 4px;
        box-shadow: 0 6px 18px rgba(0,0,0,.18); min-width: 230px; padding: 6px 0;
    }
    .menu-deroulant:hover .panneau, .menu-deroulant:focus-within .panneau { display: block; }
    .menu-deroulant .groupe-titre {
        font-size: 12px; text-transform: uppercase; letter-spacing: .6px; color: #777;
        padding: 7px 14px 3px; border-top: 1px solid #eee; margin-top: 4px;
    }
    .menu-deroulant .groupe-titre:first-child { border-top: none; margin-top: 0; }
    .menu-deroulant .panneau a {
        display: block; padding: 7px 14px; color: var(--bleu-fonce);
        text-decoration: none; font-size: 15px;
    }
    .menu-deroulant .panneau a:hover { background: var(--bleu-clair); }
    /* Badge vert : nombre de communiques non lus (etape 11) */
    .cloche {
        position: relative; display: inline-flex; align-items: center; gap: 5px;
        background: transparent; border: none; color: #fff; cursor: pointer;
        font-family: inherit; font-size: 15px; padding: 4px 6px; border-radius: 3px;
    }
    .cloche:hover { background: rgba(255,255,255,.14); }
    .badge-vert {
        background: #43a047; color: #fff; border: 1px solid #fff;
        min-width: 19px; height: 19px; line-height: 17px; text-align: center;
        border-radius: 10px; font-size: 12px; font-weight: bold; padding: 0 4px;
    }
    .badge-vert.zero { background: #6b7280; }
    .badge-etat {
        background: #6b7280; color: #fff; border: 1px solid #9ca3af;
        padding: 2px 8px; border-radius: 10px; font-size: 12px; white-space: nowrap;
    }
    /* Accueil personnalise : bienvenue + mention du role (etape visuelle) */
    .bienvenue {
        background: var(--bleu-clair); border: 1px solid #c9d6ea; border-radius: 4px;
        padding: 7px 12px; margin: 0 0 12px; font-size: 16px; color: #10233f;
    }
    .bienvenue .badge { margin-left: 6px; background: var(--bleu-fonce); }
    /* Recherche par mot-cle du dashboard etudiant (petite loupe) */
    .recherche-loupe { display: flex; align-items: center; gap: 8px; }
    .recherche-loupe .loupe { margin: 0; font-size: 17px; }
    .recherche-loupe input[type=search] { flex: 1; margin: 0; }
    .ligne-categorie { padding: 6px 0; border-bottom: 1px dashed #eceff3; }
    .ligne-categorie:last-child { border-bottom: none; }
    .ligne-categorie .petit { display: inline-block; margin-left: 8px; }
    /* Cartes repliables de la page « Communiqués » (style v4) */
    summary { cursor: pointer; font-weight: bold; }
    details.carte summary { color: var(--bleu-fonce); font-size: 16px; }
    details.carte summary::marker { color: var(--bleu-fonce); }
    .compteur {
        display: inline-block; min-width: 22px; margin-left: 6px;
        border: 2px solid var(--vert); border-radius: 11px;
        text-align: center; font-size: 13px; color: var(--vert); font-weight: bold;
        padding: 0 5px;
    }
    header.entete .droite { margin-left: auto; display: flex; align-items: center; gap: 12px; font-size: 15px; }
    header.entete .badge {
        background: var(--bleu-moyen); color: #10233f;
        padding: 2px 8px; border-radius: 10px; font-size: 13px;
    }
    main { max-width: 1100px; margin: 20px auto; padding: 0 16px; }
    h1 { color: var(--bleu-fonce); font-size: 27px; margin: 0 0 6px; }
    h2 { color: var(--bleu-fonce); font-size: 21px; margin: 22px 0 8px; }
    h3 { color: var(--bleu-fonce); font-size: 17px; margin: 16px 0 6px; }
    .sous-titre { color: #555; margin-top: 0; font-size: 15px; }
    .carte {
        background: #fff; border: 1px solid var(--gris);
        border-top: 1px solid var(--bleu-fonce);
        border-radius: 6px;
        padding: 12px 14px; margin-bottom: 12px;
        overflow-wrap: break-word;
    }
    .message { padding: 10px 14px; border-radius: 3px; margin-bottom: 14px; font-size: 15px; }
    .succes { background: #e8f5e9; border: 1px solid var(--vert); color: #1b5e20; }
    .erreur { background: #fdecea; border: 1px solid var(--rouge); color: #7f1d1d; }
    .alerte { background: var(--jaune); border: 1px solid #b8a000; color: #5c5000; }
    ul.erreurs { margin: 0; padding-left: 18px; }
    label { display: block; font-weight: bold; margin: 12px 0 4px; font-size: 15px; }
    input[type=text], input[type=search], input[type=password], input[type=date], input[type=email],
    input[type=file], select, textarea {
        width: 100%; max-width: 100%; padding: 8px 10px; border: 1px solid #999;
        border-radius: 3px; font-family: inherit; font-size: 15px; background: #fff;
    }
    textarea { min-height: 130px; resize: vertical; }
    .champ-erreur { color: var(--rouge); font-size: 14px; margin-top: 3px; }
    .bouton {
        display: inline-block; background: var(--bleu-fonce); color: #fff;
        border: none; padding: 9px 18px; border-radius: 3px; cursor: pointer;
        font-family: inherit; font-size: 15px; text-decoration: none;
    }
    .bouton:hover { background: #24406f; }
    .bouton-secondaire { background: #6b7280; }
    .bouton-rouge { background: var(--rouge); }
    .bouton-vert { background: var(--vert); }
    .bouton-petit { padding: 4px 10px; font-size: 13px; }
    table { width: 100%; border-collapse: collapse; background: #fff; font-size: 15px; }
    th, td { border: 1px solid var(--gris); border-width: 0 0 1px; padding: 7px 9px; text-align: left; vertical-align: top; }
    th { background: var(--bleu-clair); color: #10233f; }
    tr:nth-child(even) td { background: #fafbfc; }
    /* Tableaux larges : defilement horizontal au lieu de debordement */
    .scroll-x { overflow-x: auto; max-width: 100%; margin-bottom: 12px; }
    .scroll-x table { margin-bottom: 0; }
    .etiquette {
        display: inline-block; padding: 2px 9px; border-radius: 10px;
        font-size: 13px; background: var(--gris); color: #333;
    }
    .et-publiee { background: #d9f2e0; color: #1b5e20; }
    .et-soumise { background: var(--jaune); color: #6b5b00; }
    .et-rejettee { background: #fdecea; color: #7f1d1d; }
    .et-brouillon { background: var(--bleu-clair); color: var(--bleu-fonce); }
    .grille { display: flex; flex-wrap: wrap; gap: 16px; }
    .grille > * { flex: 1 1 320px; }
    .ligne { display: flex; gap: 16px; flex-wrap: wrap; }
    .ligne > * { flex: 1 1 260px; }
    .case { display: flex; align-items: center; gap: 6px; font-weight: normal; margin: 4px 0; }
    .case input { width: auto; }
    fieldset { border: 1px solid var(--gris); border-radius: 3px; padding: 10px 14px; margin-top: 12px; }
    /* Ciblage : classes regroupees par niveau (style v4) */
    .groupe-niveau { margin-bottom: 6px; }
    .classes { padding-left: 20px; display: flex; flex-wrap: wrap; gap: 2px 16px; }
    legend { font-weight: bold; color: var(--bleu-fonce); font-size: 15px; padding: 0 6px; }
    .pagination { margin-top: 14px; display: flex; gap: 6px; flex-wrap: wrap; }
    .pagination a, .pagination span {
        padding: 5px 11px; border: 1px solid var(--gris); background: #fff;
        text-decoration: none; border-radius: 3px; font-size: 14px;
    }
    .pagination .actif { background: var(--bleu-fonce); color: #fff; border-color: var(--bleu-fonce); }
    footer.pied {
        max-width: 1100px; margin: 30px auto 20px; padding: 12px 16px;
        border-top: 2px solid var(--bleu-moyen); color: #555; font-size: 14px;
    }
    .note { background: var(--jaune); border: 1px solid #d9d97a; padding: 8px 12px; font-size: 14px; }
    .petit { font-size: 13px; color: #666; }
    code { background: #eee; padding: 1px 5px; border-radius: 2px; }

    /* ---------- Aucun debordement (ergonomie) ---------- */
    main { overflow-wrap: break-word; }
    img, video, iframe { max-width: 100%; height: auto; }
    pre { overflow-x: auto; max-width: 100%; }
    header.entete .droite { flex-wrap: wrap; min-width: 0; }
    header.entete .logo { min-width: 0; flex-wrap: wrap; }
    .ligne > *, .grille > * { min-width: 0; }
    .menu-deroulant .panneau { max-width: calc(100vw - 40px); }
    details summary { overflow-wrap: break-word; }

    /* Petits ecrans : le titre long du logo se replie */
    @media (max-width: 640px) {
        header.entete .tagline { display: none; }
        header.entete { padding: 10px 12px; gap: 10px; }
        h1 { font-size: 23px; }
        main { margin-top: 14px; padding: 0 12px; }
        .bienvenue { font-size: 15px; }
    }
</style>
</head>
<body>

<header class="entete">
    <span class="logo"><img src="{{ url('logo.png') }}" alt="Logo DIGITAL-BOARD" class="logo-img"> DIGITAL-BOARD <span class="tagline" style="font-weight:normal;font-size:15px;opacity:.9">— Babillard de l'IAI Yaoundé</span></span>
    @auth
        @php
            $nonLues = auth()->user()->communiquesNonLues();
        @endphp
    <div class="menu-deroulant">
        <button type="button">☰ Fonctionnalités ▾</button>
        <div class="panneau">
            @php
                $u = auth()->user();
            @endphp
            <div class="groupe-titre">Consultation</div>
            <a href="{{ url('/') }}">Accueil — le babillard</a>
            <a href="{{ url('archives') }}">📦 Archives</a>
            <a href="{{ url('notifications') }}">🔔 Notifications</a>

            @if($u->peutRediger())
                <div class="groupe-titre">Rédaction</div>
                <a href="{{ url('mes-annonces') }}">Communiqués</a>
                <a href="{{ url('annonces/nouvelle') }}">+ Nouvelle annonce</a>
            @endif

            @if($u->peutValider())
                <div class="groupe-titre">Validation</div>
                <a href="{{ url('validation') }}">Messages (communiqués en attente)</a>
            @endif

            @if($u->gererComptes())
                <div class="groupe-titre">Administration</div>
                <a href="{{ url('admin/import') }}">Import Excel/CSV</a>
                <a href="{{ url('admin/comptes') }}">Comptes</a>
            @endif

            <div class="groupe-titre">Application</div>
            <a href="{{ url('installation') }}">📱 Installer l'app</a>
        </div>
    </div>
    @else
        <nav>
            <a href="{{ url('/') }}">Accueil</a>
            <a href="{{ url('installation') }}">📱 Installer l'app</a>
        </nav>
    @endauth
    <div class="droite">
        @auth
            {{-- Cloche a double fonction : clic = activer / desactiver les notifications.
                 Activee : 🔔 + badge vert des non lus. Desactivee : 🔕 + « pas activees ». --}}
            <button type="button" class="cloche" id="btn-sonnerie"
                    title="Notifications activées — cliquer pour désactiver">
                <span id="cloche-symbole">🔔</span>
                <span class="badge-vert {{ $nonLues ? '' : 'zero' }}" id="cloche-badge">{{ $nonLues }}</span>
                <span class="badge-etat" id="cloche-etat" style="display:none">Notifications pas activées</span>
            </button>
            <span>{{ auth()->user()->nomComplet() }}</span>
            <span class="badge">{{ auth()->user()->libelleRole() }}</span>
            <form method="POST" action="{{ url('deconnexion') }}" style="display:inline">
                @csrf
                <button class="bouton bouton-secondaire bouton-petit" type="submit">Déconnexion</button>
            </form>
        @else
            <a href="{{ url('activation') }}" style="color:#fff">Activer mon compte</a>
            <a href="{{ url('connexion') }}" style="color:#fff">Connexion</a>
        @endauth
    </div>
</header>

<main>
    @if(session('succes'))
        <div class="message succes">{{ session('succes') }}</div>
    @endif

    @if($errors->any())
        <div class="message erreur">
            <strong>Corrigez les points suivants :</strong>
            <ul class="erreurs">
                @foreach($errors->all() as $erreur)
                    <li>{{ $erreur }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('contenu')
</main>

<footer class="pied">
    <strong>DIGITAL-BOARD</strong> — babillard virtuel de l'Institut Africain d'Informatique (IAI) — Paul Biya Technological Centre of Excellence,
    P.O. Box 13719 Yaoundé, tél. (237) 227 29 958, www.iaicameroun.com.<br>
    Projet d'analyse et de conception — données de démonstration fictives.
</footer>

<script>
/*
|---------------------------------------------------------------------------
| Sonnerie des nouvelles annonces + notifications + application installable
|---------------------------------------------------------------------------
| - toutes les 20 s, l'application interroge /notifications/nouvelles ;
| - si une nouvelle annonce est apparue : sonnerie + notification ;
| - le bouton "Notifications" demande la permission au navigateur ;
| - le service worker (sw.js) permet l'installation sur telephone (PWA).
*/
(function () {
    'use strict';

    var URL_JSON   = @json(url('notifications/nouvelles'));
    var URL_ACCUEIL = @json(url('/'));
    var URL_ICONE  = @json(url('icones/icon-192.png'));
    var CLE        = 'babillard_derniere_annonce';
    var dernier    = null;   // id de la derniere annonce connue
    var premier    = true;   // premier tour : on initialise sans sonner

    /* Notifications coupees par l'utilisateur (cloche a double fonction). */
    function muet() { return localStorage.getItem('babillard_muet') === '1'; }

    /* --- Sonnerie (deux notes, sans fichier audio) --- */
    function sonnerie() {
        if (muet()) return;
        try {
            var AC = window.AudioContext || window.webkitAudioContext;
            if (!AC) return;
            var ctx = new AC();
            var notes = [880, 1174.7]; // la 5, re 6
            notes.forEach(function (freq, i) {
                var t = ctx.currentTime + i * 0.18;
                var osc = ctx.createOscillator();
                var gain = ctx.createGain();
                osc.type = 'sine';
                osc.frequency.value = freq;
                gain.gain.setValueAtTime(0.0001, t);
                gain.gain.exponentialRampToValueAtTime(0.30, t + 0.02);
                gain.gain.exponentialRampToValueAtTime(0.0001, t + 0.60);
                osc.connect(gain);
                gain.connect(ctx.destination);
                osc.start(t);
                osc.stop(t + 0.65);
            });
        } catch (e) { /* son indisponible : on continue sans */ }
    }

    /* --- Notification du navigateur (ou du service worker) --- */
    function notifier(titre) {
        if (muet()) return;
        var options = {
            body: titre,
            icon: URL_ICONE,
            tag: 'nouvelle-annonce',
            renotify: true
        };
        if ('serviceWorker' in navigator && navigator.serviceWorker.controller) {
            navigator.serviceWorker.ready.then(function (reg) {
                if (reg.active) reg.active.postMessage({ type: 'notification', titre: titre, options: options });
            }).catch(function () {});
            return;
        }
        if ('Notification' in window && Notification.permission === 'granted') {
            try { new Notification('DIGITAL-BOARD — nouvelle annonce', options); } catch (e) {}
        }
    }

    /* --- Bandeau discret en haut de la page --- */
    function bandeau(titre) {
        if (muet()) return;
        var d = document.createElement('div');
        d.id = 'sonnerie-bandeau';
        d.style.cssText = 'position:fixed;top:8px;right:8px;z-index:9999;background:#FFFFCC;' +
            'border:2px solid #2F5496;border-radius:4px;padding:10px 14px;max-width:330px;' +
            'font-family:"Times New Roman",serif;font-size:15px;box-shadow:0 3px 10px rgba(0,0,0,.25)';
        d.innerHTML = '<strong style="color:#2F5496">🔔 Nouvelle annonce</strong><br>' +
            titre + '<br><a href="' + URL_ACCUEIL + '">Voir le babillard →</a>';
        document.body.appendChild(d);
        setTimeout(function () { if (d.parentNode) d.parentNode.removeChild(d); }, 12000);
    }

    /* --- Verification periodique --- */
    function verifier() {
        fetch(URL_JSON, { headers: { 'Accept': 'application/json' } })
            .then(function (r) { return r.ok ? r.json() : null; })
            .then(function (d) {
                if (!d || d.id === null || d.id === undefined) return;
                var id = Number(d.id);
                if (premier) {
                    premier = false;
                    var enregistre = Number(localStorage.getItem(CLE) || id);
                    // nouvelle annonce apparue depuis la derniere visite : on sonne
                    if (enregistre && id > enregistre) {
                        dernier = id;
                        localStorage.setItem(CLE, String(id));
                        sonnerie(); notifier(d.titre); bandeau(d.titre);
                        return;
                    }
                    dernier = id;
                    localStorage.setItem(CLE, String(id));
                    return;
                }
                if (dernier !== null && id > dernier) {
                    dernier = id;
                    localStorage.setItem(CLE, String(id));
                    sonnerie(); notifier(d.titre); bandeau(d.titre);
                }
            })
            .catch(function () { /* pas de reseau : on reessayera */ });
    }

    setInterval(verifier, 20000);
    setTimeout(verifier, 3000);

    /* --- Cloche a double fonction : un clic active, un clic desactive --- */
    var btn = document.getElementById('btn-sonnerie');
    var URL_ETAT  = @json(url('notifications/etat'));
    var URL_ABNON = @json(url('notifications/abonnement'));
    var URL_PREF  = @json(url('notifications/preference'));
    var connecte  = @json(auth()->check());
    var actives   = @json(auth()->check() ? (bool) auth()->user()->notifications_actives : false);
    var clePublique = null;
    var abonne = false;
    var enCours = false;

    function afficherCloche() {
        if (!btn) return;
        var symbole = document.getElementById('cloche-symbole');
        var badge   = document.getElementById('cloche-badge');
        var etat    = document.getElementById('cloche-etat');
        if (actives) {
            symbole.textContent = '🔔';
            badge.style.display = '';
            etat.style.display = 'none';
            btn.title = 'Notifications activées — cliquer pour désactiver';
        } else {
            symbole.textContent = '🔕';
            badge.style.display = 'none';
            etat.style.display = '';
            btn.title = 'Notifications pas activées — cliquer pour activer';
        }
    }

    function cleVersOctets(cle) {
        var p = cle.replace(/-/g, '+').replace(/_/g, '/');
        while (p.length % 4) p += '=';
        var bin = atob(p), octets = new Uint8Array(bin.length);
        for (var i = 0; i < bin.length; i++) octets[i] = bin.charCodeAt(i);
        return octets;
    }

    function enTeteCsrf() {
        var m = document.cookie.match(/XSRF-TOKEN=([^;]+)/);
        return m ? decodeURIComponent(m[1]) : '';
    }

    function rafraichirEtat() {
        if (!connecte || !btn) return;
        fetch(URL_ETAT, { headers: { 'Accept': 'application/json' } })
            .then(function (r) { return r.ok ? r.json() : null; })
            .then(function (d) {
                if (!d) return;
                clePublique = d.cle_publique;
                abonne = !!d.abonne;
            })
            .catch(function () { /* hors ligne : on reessaiera */ });
    }

    /* Activation : permission + abonnement push (si le navigateur le gere). */
    function abonner() {
        if (!('Notification' in window) || !('serviceWorker' in navigator) || !('PushManager' in window)) return;
        if (!clePublique) { rafraichirEtat(); return; }
        if (Notification.permission === 'denied') return;
        var demande = Notification.permission === 'granted'
            ? Promise.resolve('granted')
            : Notification.requestPermission();
        demande.then(function (p) {
            if (p !== 'granted') return;
            return navigator.serviceWorker.ready.then(function (reg) {
                return reg.pushManager.subscribe({
                    userVisibleOnly: true,
                    applicationServerKey: cleVersOctets(clePublique)
                });
            }).then(function (abo) {
                abonne = true;
                return fetch(URL_ABNON, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-XSRF-TOKEN': enTeteCsrf()
                    },
                    body: JSON.stringify({
                        endpoint: abo.endpoint,
                        p256dh: abo.keys.p256dh,
                        auth: abo.keys.auth
                    })
                });
            }).catch(function () { /* push indisponible : la preference suffit */ });
        });
    }

    /* Desactivation : on retire l'abonnement push de cet appareil. */
    function desabonner() {
        if (!('serviceWorker' in navigator) || !('PushManager' in navigator ? true : false)) return;
        navigator.serviceWorker.ready.then(function (reg) {
            return reg.pushManager.getSubscription();
        }).then(function (abo) {
            if (!abo) return;
            var endpoint = abo.endpoint;
            return abo.unsubscribe().then(function () {
                return fetch(URL_ABNON, {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-XSRF-TOKEN': enTeteCsrf()
                    },
                    body: JSON.stringify({ endpoint: endpoint })
                });
            });
        }).then(function () { abonne = false; })
          .catch(function () { /* rien a retirer */ });
    }

    if (btn) {
        btn.addEventListener('click', function () {
            if (!connecte) {
                alert('Connectez-vous pour gérer les notifications.');
                return;
            }
            if (enCours) return;
            enCours = true;

            var cible = actives ? 0 : 1;
            fetch(URL_PREF, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-XSRF-TOKEN': enTeteCsrf()
                },
                body: JSON.stringify({ actives: cible })
            }).then(function (r) {
                if (!r.ok) throw new Error('enregistrement refuse');
                actives = cible === 1;
                if (actives) {
                    localStorage.removeItem('babillard_muet');
                    abonner();
                    sonnerie();
                } else {
                    localStorage.setItem('babillard_muet', '1');
                    desabonner();
                }
                afficherCloche();
            }).catch(function () {
                alert('Enregistrement impossible : réessayez.');
            }).then(function () { enCours = false; });
        });

        afficherCloche();
        rafraichirEtat();
    }

    /* --- Application installable (PWA) --- */
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', function () {
            navigator.serviceWorker.register(@json(url('sw.js')), { scope: @json(rtrim(url('/'), '/') . '/') })
                .catch(function () { /* service worker indisponible : l'appli reste utilisable */ });
        });
    }
})();
</script>

</body>
</html>
