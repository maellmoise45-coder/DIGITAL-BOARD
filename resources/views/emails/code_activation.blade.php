<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body style="margin:0;padding:0;background:#f2f4f8;font-family:Georgia,'Times New Roman',serif;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f2f4f8;padding:24px 0;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" style="max-width:520px;background:#ffffff;border:1px solid #d9d9d9;border-top:5px solid #2F5496;border-radius:4px;">
                    <tr>
                        <td style="padding:22px 28px 6px;">
                            <img src="{{ url('logo.png') }}" alt="" width="56" height="56"
                                 style="display:block;border-radius:12px;margin-bottom:12px;">
                            <h1 style="margin:0;font-size:21px;color:#2F5496;">DIGITAL-BOARD</h1>
                            <p style="margin:4px 0 0;font-size:14px;color:#666;">Babillard virtuel de l'IAI Yaoundé</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:14px 28px 26px;">
                            <p style="font-size:16px;color:#1a1a1a;margin:0 0 14px;">
                                Bonjour <strong>{{ $nom }}</strong>,
                            </p>
                            <p style="font-size:16px;color:#1a1a1a;margin:0 0 18px;">
                                Voici votre code d'activation pour le compte
                                <strong>{{ $matricule }}</strong>. Saisissez-le dans
                                l'application pour continuer.
                            </p>

                            <div style="background:#D9E1F2;border:1px dashed #2F5496;border-radius:6px;
                                        padding:16px;text-align:center;margin:0 0 18px;">
                                <span style="display:inline-block;font-size:34px;font-weight:bold;
                                             letter-spacing:9px;color:#2F5496;">
                                    {{ $code }}
                                </span>
                            </div>

                            <p style="font-size:14px;color:#555;margin:0 0 6px;">
                                Ce code est valable <strong>{{ $minutes }} minutes</strong>.
                            </p>
                            <p style="font-size:14px;color:#555;margin:0;">
                                Si vous n'êtes pas à l'origine de cette demande, ignorez simplement
                                ce message : votre compte reste inactif.
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:14px 28px;background:#f7f8fa;border-top:1px solid #e3e6ea;">
                            <p style="margin:0;font-size:13px;color:#777;">
                                DIGITAL-BOARD — Institut Africain d'Informatique (IAI), Yaoundé.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
