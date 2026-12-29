<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Installer DIGITAL-BOARD</title>
<link rel="manifest" href="{{ url('manifest.json') }}">
<meta name="theme-color" content="#2F5496">
<link rel="icon" href="{{ url('icones/icon-192.png') }}" sizes="192x192" type="image/png">
<style>
    :root {
        --bleu: #2F5496;
        --bleu-fonce: #24406f;
        --bleu-clair: #D9E1F2;
        --jaune: #FFFFCC;
        --gris: #D9D9D9;
    }
    * { box-sizing: border-box; }
    body {
        margin: 0;
        font-family: "Times New Roman", Georgia, serif;
        font-size: 16px;
        color: #1a1a1a;
        background: linear-gradient(160deg, #2F5496 0%, #3f6bb5 45%, #D9E1F2 100%);
        min-height: 100vh;
    }
    .zone {
        max-width: 760px;
        margin: 0 auto;
        padding: 26px 16px 40px;
    }
    .haut { text-align: center; color: #fff; margin-bottom: 18px; }
    .haut .logo-install {
        width: 74px; height: 74px; border-radius: 18px; display: block;
        margin: 0 auto 12px; box-shadow: 0 6px 20px rgba(0,0,0,.28);
    }
    .haut .marque {
        display: inline-block; background: #fff; color: var(--bleu);
        font-weight: bold; letter-spacing: 2px; padding: 8px 18px;
        border-radius: 30px; font-size: 20px; box-shadow: 0 4px 14px rgba(0,0,0,.2);
    }
    .haut p { margin: 10px 0 0; font-size: 15px; opacity: .95; }

    .etapes { display: flex; justify-content: center; gap: 8px; margin: 0 0 16px; }
    .etapes span {
        width: 30px; height: 6px; border-radius: 4px; background: rgba(255,255,255,.4);
        display: inline-block;
    }
    .etapes span.actif { background: #fff; }

    .panneau {
        background: #fff; border-radius: 10px; padding: 22px 22px 24px;
        box-shadow: 0 10px 30px rgba(0,0,0,.22);
    }
    h1 { color: var(--bleu); font-size: 25px; margin: 0 0 4px; }
    .sous { color: #555; font-size: 15px; margin: 0 0 18px; }

    .cartes { display: flex; gap: 14px; flex-wrap: wrap; }
    .carte-choix {
        flex: 1 1 240px; border: 2px solid var(--gris); border-radius: 10px;
        background: #fafbfc; padding: 18px 16px; text-align: center; cursor: pointer;
        font-family: inherit; font-size: 16px; color: #1a1a1a;
        transition: transform .12s, border-color .12s, background .12s;
    }
    .carte-choix:hover, .carte-choix:focus { border-color: var(--bleu); background: var(--bleu-clair); transform: translateY(-2px); }
    .carte-choix .icone { font-size: 40px; display: block; margin-bottom: 8px; }
    .carte-choix .titre { font-weight: bold; color: var(--bleu); font-size: 18px; }
    .carte-choix .detail { display: block; font-size: 14px; color: #666; margin-top: 6px; }
    .carte-choix.recommande { border-color: var(--bleu); background: var(--bleu-clair); }
    .carte-choix .etiquette {
        display: inline-block; background: var(--bleu); color: #fff; font-size: 12px;
        padding: 2px 10px; border-radius: 12px; margin-bottom: 6px;
    }

    ol.mode { padding-left: 20px; margin: 0 0 6px; }
    ol.mode li { margin: 0 0 12px; line-height: 1.5; }
    ol.mode li strong { color: var(--bleu); }

    .encart {
        background: var(--jaune); border-left: 4px solid #b8a000;
        padding: 10px 14px; border-radius: 4px; font-size: 15px; margin: 14px 0;
    }
    .pourquoi { list-style: none; padding: 0; margin: 0 0 6px; }
    .pourquoi li {
        display: flex; gap: 12px; align-items: flex-start;
        padding: 12px 0; border-bottom: 1px solid #eee;
    }
    .pourquoi li:last-child { border-bottom: none; }
    .pourquoi .rond {
        flex: 0 0 34px; height: 34px; border-radius: 50%; background: var(--bleu-clair);
        color: var(--bleu); font-size: 18px; display: flex; align-items: center; justify-content: center;
    }
    .pourquoi .texte strong { display: block; color: var(--bleu); margin-bottom: 2px; }
    .pourquoi .texte span { font-size: 15px; color: #444; }

    .actions { margin-top: 20px; display: flex; gap: 10px; flex-wrap: wrap; align-items: center; }
    .bouton {
        display: inline-block; background: var(--bleu); color: #fff; border: none;
        padding: 11px 22px; border-radius: 5px; cursor: pointer;
        font-family: inherit; font-size: 16px; text-decoration: none;
    }
    .bouton:hover { background: var(--bleu-fonce); }
    .bouton-secondaire { background: #6b7280; }
    .lien { color: var(--bleu); font-size: 15px; text-decoration: none; }
    .lien:hover { text-decoration: underline; }
    .fin { text-align: center; }
    .fin .lien { display: inline-block; margin-top: 6px; }
    .masque { display: none; }
    .petit { font-size: 13px; color: #777; margin-top: 14px; text-align: center; }

    /* ---- tous les ecrans ---- */
    @media (max-width: 560px) {
        .zone { padding: 18px 12px 30px; }
        h1 { font-size: 22px; }
        .panneau { padding: 18px 16px 20px; }
        .carte-choix { flex: 1 1 100%; }
        .actions .bouton { width: 100%; text-align: center; }
        .haut .marque { font-size: 17px; }
    }
    @media (prefers-color-scheme: dark) {
        body { background: linear-gradient(160deg, #16294a 0%, #2F5496 55%, #24406f 100%); }
    }
</style>
</head>
<body>
<div class="zone">

    <div class="haut">
        <img src="{{ url('logo.png') }}" alt="" class="logo-install">
        <span class="marque">DIGITAL-BOARD</span>
        <p>Babillard virtuel de l'IAI Yaoundé — installez-le comme une vraie application</p>
    </div>

    <div class="etapes" aria-hidden="true">
        <span class="actif" id="pastille1"></span>
        <span id="pastille2"></span>
        <span id="pastille3"></span>
    </div>

    <div class="panneau">

        <!-- ================= ETAPE 1 : appareil ================= -->
        <section id="etape1">
            <h1>Sur quel appareil souhaitez-vous l'utiliser&nbsp;?</h1>
            <p class="sous">Nous adaptons les instructions à votre appareil et à votre navigateur.</p>

            <div class="cartes">
                <button type="button" class="carte-choix" id="choix-telephone" data-appareil="telephone">
                    <span class="icone">📱</span>
                    <span class="titre">Téléphone</span>
                    <span class="detail">Android (Chrome) ou iPhone (Safari)</span>
                </button>

                <button type="button" class="carte-choix" id="choix-bureau" data-appareil="bureau">
                    <span class="icone">💻</span>
                    <span class="titre">Ordinateur — bureau</span>
                    <span class="detail">Windows, Mac ou Linux</span>
                </button>
            </div>

            <div class="actions">
                <a class="lien" href="{{ url('connexion') }}">Continuer dans le navigateur, sans installer →</a>
            </div>

            <p class="petit">L'installation est gratuite, occupe quelques Ko et se retire à tout moment.</p>
        </section>

        <!-- ================= ETAPE 2 : mode d'emploi ================= -->
        <section id="etape2" class="masque">
            <h1 id="titre2">Comment installer</h1>
            <p class="sous" id="sous2">Suivez les étapes ci-dessous, puis revenez à la page suivante.</p>

            <!-- Téléphone / iPhone (Safari) -->
            <div class="masque" id="mode-iphone">
                <ol class="mode">
                    <li>Ouvrez cette page dans <strong>Safari</strong> (l'application Safari, pas Chrome).</li>
                    <li>Touchez le bouton <strong>Partager</strong> <span style="font-size:18px">⬆</span> en bas au milieu.</li>
                    <li>Choisissez <strong>« Sur l'écran d'accueil »</strong>.</li>
                    <li>Touchez <strong>Ajouter</strong> en haut à droite : l'icône <strong>DIGITAL-BOARD</strong> apparaît.</li>
                </ol>
                <div class="encart">Sur iPhone, l'installation se fait uniquement depuis <strong>Safari</strong>.</div>
            </div>

            <!-- Téléphone / Android (Chrome) -->
            <div class="masque" id="mode-android">
                <ol class="mode">
                    <li>Ouvrez cette page dans <strong>Chrome</strong>.</li>
                    <li>Touchez les <strong>trois points ⋮</strong> en haut à droite.</li>
                    <li>Choisissez <strong>« Installer l'application »</strong> ou <strong>« Ajouter à l'écran d'accueil »</strong>.</li>
                    <li>Confirmez avec <strong>Installer</strong> : l'icône <strong>DIGITAL-BOARD</strong> apparaît.</li>
                </ol>
                <button type="button" class="bouton masque" id="btn-installer">⬇ Installer maintenant</button>
            </div>

            <!-- Bureau / Chrome ou Edge -->
            <div class="masque" id="mode-chrome">
                <ol class="mode">
                    <li>Cliquez sur l'icône d'installation <span style="font-size:17px">⬇</span> dans la barre d'adresse (à droite de la barre).</li>
                    <li>Sinon, ouvrez le <strong>menu ⋮</strong> → <strong>« Installer DIGITAL-BOARD… »</strong>.</li>
                    <li>Confirmez : le raccourci est créé sur votre <strong>bureau</strong> et dans le menu Démarrer.</li>
                </ol>
                <button type="button" class="bouton masque" id="btn-installer-bureau">⬇ Installer sur mon bureau</button>
                <div class="encart" id="chrome-manuel">Vous ne voyez pas l'icône&nbsp;? Utilisez <strong>Chrome</strong> ou <strong>Edge</strong> : Firefox et Internet Explorer n'installent pas les applications web.</div>
            </div>

            <!-- Bureau / Firefox ou autre -->
            <div class="masque" id="mode-firefox">
                <ol class="mode">
                    <li>Cliquez sur les <strong>trois barres ≡</strong> en haut à droite.</li>
                    <li>Choisissez <strong>« Installer ce site comme application web… »</strong> (Firefox 109+).</li>
                    <li>Confirmez : le raccourci est créé sur votre <strong>bureau</strong>.</li>
                </ol>
                <div class="encart">Si l'option n'existe pas, utilisez <strong>Chrome</strong> ou <strong>Edge</strong> pour l'installation.</div>
            </div>

            <div class="actions">
                <button type="button" class="bouton-secondaire bouton" id="retour2">← Changer d'appareil</button>
                <button type="button" class="bouton" id="suivant2">J'ai terminé, suivant →</button>
            </div>
        </section>

        <!-- ================= ETAPE 3 : pourquoi ================= -->
        <section id="etape3" class="masque">
            <h1>Pourquoi installer DIGITAL-BOARD&nbsp;?</h1>
            <p class="sous">Parce que l'application installée fait mieux qu'un simple onglet.</p>

            <ul class="pourquoi">
                <li>
                    <span class="rond">🔔</span>
                    <span class="texte">
                        <strong>Les notifications arrivent plus vite</strong>
                        <span>Une nouvelle annonce est publiée&nbsp;: le message apparaît directement sur l'écran de votre
                        téléphone ou de votre ordinateur, <u>même si l'application est fermée</u>. Pas besoin d'ouvrir
                        le site pour savoir qu'il y a du neuf.</span>
                    </span>
                </li>
                <li>
                    <span class="rond">⚡</span>
                    <span class="texte">
                        <strong>Ouverture instantanée</strong>
                        <span>Un seul toucher sur l'icône et l'application s'ouvre — plus de recherche de l'adresse
                        dans la barre du navigateur.</span>
                    </span>
                </li>
                <li>
                    <span class="rond">🖥️</span>
                    <span class="texte">
                        <strong>Plein écran, comme une vraie application</strong>
                        <span>Pas de barre d'adresse, pas d'onglets qui distraient&nbsp;: uniquement DIGITAL-BOARD,
                        avec son icône bleue.</span>
                    </span>
                </li>
                <li>
                    <span class="rond">📍</span>
                    <span class="texte">
                        <strong>Toujours à portée de main</strong>
                        <span>L'icône reste sur votre écran d'accueil ou sur votre bureau, à côté des autres
                        applications.</span>
                    </span>
                </li>
            </ul>

            <div class="encart">
                Les notifications ne sont envoyées que si vous les activez ensuite dans l'application
                (bouton <strong>🔔 Activer les notifications</strong>) — vous gardez la main.
            </div>

            <div class="actions fin">
                <a class="bouton" href="{{ url('connexion') }}">Continuer vers la connexion →</a>
            </div>
            <p class="petit">
                <a class="lien" href="{{ url('installation') }}" id="recommencer">← Recommencer l'assistant</a>
                &nbsp;·&nbsp;
                <a class="lien" href="{{ url('/') }}">Aller directement au babillard</a>
            </p>
        </section>

    </div>
</div>

<script>
(function () {
    'use strict';

    var appareil = null;        // 'telephone' | 'bureau'
    var inviteInstallation = null;   // evenement beforeinstallprompt retenu

    var $ = function (id) { return document.getElementById(id); };
    var modes = ['mode-iphone', 'mode-android', 'mode-chrome', 'mode-firefox'];

    /* ---------- detection appareil + navigateur ---------- */
    var ua = navigator.userAgent || '';
    var estTelephone = /Android|iPhone|iPad|iPod|Mobile/i.test(ua);
    var estIOS = /iPhone|iPad|iPod/i.test(ua);
    var estSafari = /Safari/i.test(ua) && !/Chrome|CriOS|Chromium|Edg|OPR|FxiOS/i.test(ua);
    var estFirefox = /Firefox|FxiOS/i.test(ua);
    var estChrome = /Chrome|CriOS|Chromium/i.test(ua) && !/Edg/i.test(ua);
    var estEdge = /Edg/i.test(ua);

    function afficher(idSection) {
        ['etape1', 'etape2', 'etape3'].forEach(function (s) {
            $(s).classList.toggle('masque', s !== idSection);
        });
        var n = idSection === 'etape1' ? 1 : (idSection === 'etape2' ? 2 : 3);
        for (var i = 1; i <= 3; i++) {
            $('pastille' + i).classList.toggle('actif', i === n);
        }
        window.scrollTo(0, 0);
    }

    function choisirMode() {
        var mode = 'mode-chrome';
        if (appareil === 'telephone') {
            mode = estIOS ? 'mode-iphone' : 'mode-android';
        } else if (estFirefox) {
            mode = 'mode-firefox';
        } else if (!estChrome && !estEdge) {
            mode = 'mode-firefox';   // navigateur inconnu : on propose Firefox / Chrome
        }

        modes.forEach(function (m) { $(m).classList.toggle('masque', m !== mode); });

        var navigateur = estEdge ? 'Edge' : (estChrome ? 'Chrome' : (estFirefox ? 'Firefox' : (estSafari ? 'Safari' : 'votre navigateur')));
        if (appareil === 'telephone') {
            $('titre2').textContent = 'Installer sur votre téléphone (' + navigateur + ')';
            $('sous2').textContent = 'L\'application s\'ajoutera à votre écran d\'accueil, à côté de vos autres applications.';
        } else {
            $('titre2').textContent = 'Installer sur votre bureau (' + navigateur + ')';
            $('sous2').textContent = 'Un raccourci DIGITAL-BOARD sera créé sur votre ordinateur.';
        }
    }

    /* ---------- choix de l'appareil ---------- */
    function selectionner(appareilChoisi) {
        appareil = appareilChoisi;
        $('choix-telephone').classList.toggle('recommande', appareilChoisi === 'telephone');
        $('choix-bureau').classList.toggle('recommande', appareilChoisi === 'bureau');
        choisirMode();
        afficher('etape2');
    }

    $('choix-telephone').addEventListener('click', function () { selectionner('telephone'); });
    $('choix-bureau').addEventListener('click', function () { selectionner('bureau'); });
    $('retour2').addEventListener('click', function () { afficher('etape1'); });
    $('suivant2').addEventListener('click', function () { afficher('etape3'); });

    /* ---------- installation native (quand le navigateur la propose) ---------- */
    window.addEventListener('beforeinstallprompt', function (e) {
        e.preventDefault();
        inviteInstallation = e;
        var cible = (appareil === 'bureau') ? $('btn-installer-bureau') : $('btn-installer');
        if (cible) cible.classList.remove('masque');
    });

    function installer(bouton) {
        if (!inviteInstallation) { return; }
        inviteInstallation.prompt();
        inviteInstallation.userChoice.then(function (choix) {
            if (choix.outcome === 'accepted') {
                bouton.textContent = '✅ Installation lancée';
                setTimeout(function () { afficher('etape3'); }, 900);
            }
            inviteInstallation = null;
            bouton.classList.add('masque');
        });
    }

    ['btn-installer', 'btn-installer-bureau'].forEach(function (id) {
        var b = $(id);
        if (b) { b.addEventListener('click', function () { installer(b); }); }
    });

    /* ---------- suggestion automatique selon l'appareil ---------- */
    if (estTelephone) {
        $('choix-telephone').classList.add('recommande');
        var e = document.createElement('span');
        e.className = 'etiquette';
        e.textContent = 'Détecté : votre téléphone';
        $('choix-telephone').appendChild(e);
    } else {
        $('choix-bureau').classList.add('recommande');
        var e2 = document.createElement('span');
        e2.className = 'etiquette';
        e2.textContent = 'Détecté : votre ordinateur';
        $('choix-bureau').appendChild(e2);
    }

    if ('serviceWorker' in navigator) {
        window.addEventListener('load', function () {
            navigator.serviceWorker.register({!! json_encode(url('sw.js')) !!}, { scope: {!! json_encode(rtrim(url('/'), '/') . '/') !!} }).catch(function () {});
        });
    }
})();
</script>
</body>
</html>
