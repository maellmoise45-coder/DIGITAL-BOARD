<?php

/*
|--------------------------------------------------------------------------
| Notifications push (Web Push)
|--------------------------------------------------------------------------
| Cle publique et cle privee VAPID : elles identifient ce site aupres du
| service de notification du navigateur. Generees une fois pour ce projet
| (voir le guide d'installation). En production, rester en HTTPS.
*/

return [

    'vapid' => [
        'subject'    => env('VAPID_SUBJECT', env('APP_URL', 'http://localhost')),
        'public_key' => env('VAPID_PUBLIC_KEY'),
        'private_key'=> env('VAPID_PRIVATE_KEY'),
    ],

];
