<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <title>Invitation à rejoindre UniNote</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f8fa;
            color: #333;
            margin: 0;
            padding: 0;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        .container {
            max-width: 600px;
            margin: 40px auto;
            background-color: #fff;
            padding: 30px 40px;
            border-radius: 15px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.1);
            border: 1px solid #e0e0e0;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .header h1 {
            color: #4f46e5; /* violet doux */
            font-size: 32px;
            margin: 0;
            font-weight: 700;
            letter-spacing: 1px;
        }

        p {
            font-size: 16px;
            line-height: 1.6;
            margin: 15px 0;
            color: #4b5563;
        }

        .button {
            display: inline-block;
            padding: 14px 28px;
            background: linear-gradient(90deg, #4f46e5, #6366f1);
            color: #fff !important;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 700;
            font-size: 16px;
            box-shadow: 0 4px 14px rgba(79, 70, 229, 0.3);
            transition: background 0.3s ease, box-shadow 0.3s ease;
            margin-top: 25px;
        }

        .button:hover {
            background: linear-gradient(90deg, #6366f1, #4f46e5);
            box-shadow: 0 6px 20px rgba(99, 102, 241, 0.5);
        }

        .footer {
            margin-top: 40px;
            font-size: 13px;
            color: #9ca3af;
            text-align: center;
            border-top: 1px solid #e5e7eb;
            padding-top: 20px;
        }

        @media (max-width: 600px) {
            .container {
                padding: 20px 25px;
                margin: 20px;
            }

            .header h1 {
                font-size: 24px;
            }

            .button {
                width: 100%;
                padding: 16px 0;
                text-align: center;
                font-size: 18px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>UniNote</h1>
        </div>

        <p>Bonjour {{ $user->first_name }},</p>

        <p>Vous avez été invité à rejoindre <strong>UniNote</strong>, notre plateforme de gestion des notes.</p>

        <p>Cliquez sur le bouton ci-dessous pour créer votre compte sécurisé :</p>

        <p style="text-align: center;">
            <a href="{{ $inviteUrl }}" class="button" target="_blank" rel="noopener">Créer mon compte</a>
        </p>

        <p>Si vous n'avez pas demandé cette invitation, vous pouvez ignorer cet e-mail en toute sécurité.</p>

        <div class="footer">
            &copy; {{ date('Y') }} UniNote. Tous droits réservés.
        </div>
    </div>
</body>
</html>
