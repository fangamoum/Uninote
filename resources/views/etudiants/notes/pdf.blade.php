<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Relevé de notes</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            line-height: 1.6;
            position: relative;
            background: url('chemin/vers/le-logo.png') no-repeat center;
            background-size: 60%;
            opacity: 1;
        }

        .header {
            text-align: center;
            position: relative;
        }

        .header img.logo {
            width: 100px;
            margin-bottom: 5px;
        }

        .header .address {
            font-size: 11px;
            margin-top: 4px;
        }

        h2, p {
            text-align: center;
            margin: 4px 0;
        }

        .info-table, .notes-table, .footer-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .info-table td {
            padding: 6px;
        }

        .notes-table th, .notes-table td, .footer-table td {
            border: 1px solid #000;
            padding: 6px;
            text-align: center;
        }

        .notes-table th {
            background-color: #002b5b;
            color: #ffffff;
        }

        .footer-table td {
            font-weight: bold;
        }

        .cell-red {
            background-color: #f8d7da;
            color: #721c24;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <div class="header">
        <img src="{{ base_path('public/images/logo-supmti.png') }}" alt="Logo">
        <div class="address">
            École Supérieure de Management, d’Informatique et de Télécommunications (SUP MTI)<br>
            Adresse : 123 Rue de l’Éducation, Ville, Pays – Tél : +212 5 22 00 00 00 – Email : contact@supmti.ma
        </div>
    </div>
    <h2>Relevé des notes</h2>
    <h2>Année universitaire : 2024-2025</h2>

    <p>
        Le Directeur Pédagogique de l’École Supérieure de Management, d’Informatique et de Télécommunications (SUP MTI),
        certifie que l’étudiant(e) :
    </p>

    <table class="info-table">
        <tr>
            <td><strong>Nom :</strong> {{ strtoupper($student->last_name) }}</td>
            <td><strong>Prénom :</strong> {{ $student->first_name }}</td>
        </tr>
        <tr>
            <td colspan="2"><strong>Niveau :</strong> {{ $level }}</td>
        </tr>
    </table>

    <p>a obtenu les résultats suivants :</p>

    <table class="notes-table">
        <thead>
            <tr>
                <th>Module</th>
                <th>Note module</th>
                <th>Résultat module</th>
            </tr>
        </thead>
        <tbody>
            @foreach($modulesFinal as $module)
                <tr>
                    <td>{{ $module['module_name'] }}</td>
                    <td>{{ number_format($module['note'], 2) }}</td>
                    <td class="{{ $module['result'] === 'R' ? 'cell-red' : '' }}">
                        {{ $module['result'] }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="footer-table" style="margin-top: 30px;">
        <tr>
            <td>Moyenne générale</td>
            <td class="{{ $moyenneGenerale < 10 ? 'cell-red' : '' }}">
                {{ number_format($moyenneGenerale, 2) }}
            </td>
            <td>Décision jury</td>
            <td>{{ $decision }}</td>
        </tr>
    </table>

</body>
</html>
