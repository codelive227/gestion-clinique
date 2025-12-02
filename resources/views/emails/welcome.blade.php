<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Bienvenue sur notre Clinique</title>
</head>
<body style="font-family: Arial, sans-serif; background:#f7f7f7; padding:20px;">
    
    <div style="max-width:600px;margin:auto;background:#fff;padding:30px;border-radius:8px;">

        <h1 style="color:#2c3e50; font-size:24px;">
            Bonjour {{ $user['name'] }},
        </h1>

        <p style="font-size:16px;color:#333;">
            Votre compte a été créé avec succès sur notre plateforme de gestion médicale.
        </p>

        <p style="color:#555;line-height:1.6;">
            Que vous soyez un <strong>médecin</strong>, un <strong>administrateur</strong>, 
            ou un membre de l’équipe, nous sommes ravis de vous compter parmi nous.
        </p>

        <p style="margin-top:20px;">
            <a href="{{ url('/') }}" 
               style="background:#0d6efd;color:#fff;padding:12px 20px;text-decoration:none;border-radius:6px;">
                Accéder au site
            </a>
        </p>

        <p style="color:#777;margin-top:30px;font-size:14px;">
            Si vous n’êtes pas à l’origine de cette création de compte, ignorez simplement cet email.
        </p>

        <p style="margin-top:20px;color:#333;">
            Cordialement,<br>
            <strong>L’équipe de la Clinique</strong>
        </p>

    </div>
</body>
</html>
