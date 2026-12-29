/*
| ---------------------------------------------------------------------------
| Service worker du babillard virtuel IAI Yaounde
| ---------------------------------------------------------------------------
| - affiche les notifications de nouvelles memes depuis l'application ;
| - permet l'installation sur un telephone (PWA, cf. manifest.json) ;
| - gere le clic sur une notification (ouverture de l'application).
|
| Note : les "vraies" notifications push (application fermee) exigent un
| hebergement HTTPS avec une cle Web Push ; l'application reste fonctionnelle
| en HTTP sur le serveur local.
*/

'use strict';

const VERSION = 'digital-board-v3-logo';

self.addEventListener('install', function () {
    self.skipWaiting();
});

self.addEventListener('activate', function (evenement) {
    evenement.waitUntil(self.clients.claim());
});

/* Notification demandee par la page en cours. */
self.addEventListener('message', function (evenement) {
    const donnees = evenement.data || {};
    if (donnees.type === 'notification') {
        const options = donnees.options || {};
        options.icon = options.icon || 'icones/icon-192.png';
        options.badge = options.badge || 'icones/icon-192.png';
        self.registration.showNotification(donnees.titre || 'DIGITAL-BOARD', options);
    }
});

/*
| Notification poussée par le serveur (Web Push) : elle arrive sur l'ecran
| de l'utilisateur meme si l'application est fermee.
*/
self.addEventListener('push', function (evenement) {
    let donnees = {
        titre: 'DIGITAL-BOARD — nouvelle annonce',
        message: 'Une nouvelle annonce est parue sur le babillard.',
        url: './'
    };

    if (evenement.data) {
        try {
            donnees = Object.assign(donnees, evenement.data.json());
        } catch (e) {
            donnees.message = evenement.data.text();
        }
    }

    evenement.waitUntil(
        self.registration.showNotification(donnees.titre, {
            body: donnees.message,
            icon: 'icones/icon-192.png',
            badge: 'icones/icon-192.png',
            tag: 'nouvelle-annonce',
            renotify: true,
            data: { url: donnees.url }
        })
    );
});

/* Clic sur la notification : on ouvre (ou on focusse) l'application. */
self.addEventListener('notificationclick', function (evenement) {
    evenement.notification.close();
    const url = (evenement.notification.data && evenement.notification.data.url) || './';
    evenement.waitUntil(
        self.clients.matchAll({ type: 'window', includeUncontrolled: true }).then(function (fenetres) {
            for (let i = 0; i < fenetres.length; i++) {
                if ('focus' in fenetres[i]) {
                    return fenetres[i].focus();
                }
            }
            if (self.clients.openWindow) {
                return self.clients.openWindow(url);
            }
        })
    );
});
