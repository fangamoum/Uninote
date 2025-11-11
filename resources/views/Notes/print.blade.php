<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Relevé des notes - {{ $module->module_name }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            margin: 20px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header img {

           width: 200px;
           height: auto;
        }

        .header-center {
            text-align: center;
            flex-grow: 1;
        }

        h2 {
            margin: 0;
            font-size: 18px;
        }

        .small {
            font-size: 11px;
        }

        .info-table {
            margin-top: 20px;
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        .info-table td {
            border: 1px solid #000;
            padding: 6px;
        }

        .notes-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }

        .notes-table th,
        .notes-table td {
            border: 1px solid #000;
            padding: 6px;
            text-align: center;
        }

        .notes-table th {
            background-color: #f2f2f2;
        }

        .note-finale {
            color: #007BFF; /* Bleu */
            font-weight: bold;
        }

        .etudiant-count {
            text-align: left;
            font-weight: bold;
            margin-top: 15px;
            font-size: 13px;
        }
    </style>
</head>
<body>

    <!-- HEADER -->
    <div class="header">
        <img src="{{ base_path('public/images/logo-supmti.png') }}" alt="Logo">
        <div class="header-center">
            <h2>SUPMTI MEKNÈS</h2>
            <p class="small">Année scolaire : {{ now()->year }} - {{ now()->addYear()->year }}</p>
        </div>
    </div>

    <!-- NOMBRE D'ÉTUDIANTS -->
    <p class="etudiant-count">Nombre total d’étudiants : {{ $notes->count() }}</p>

    <!-- INFORMATIONS -->
    <table class="info-table">
        <tr>
            <td><strong>Nom du professeur :</strong> {{ $module->professeur->name ?? '---' }}</td>
            <td><strong>Matière :</strong> {{ $module->module_name }}</td>
            <td><strong>Niveau :</strong> {{ $level }}</td>
        </tr>
    </table>

    <!-- TABLEAU DES NOTES -->
    <table class="notes-table">
        <thead>
            <tr>
                <th>Nom & Prénom</th>
                <th>Note CT</th>
                <th>Note EX</th>
                <th>Note Finale</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($notes as $note)
                @php
                    $ct = $note->note_ct ?? 0;
                    $ex = $note->note_ex ?? 0;
                    $final = number_format(($ct * $module->coef_ct + $ex * $module->coef_ex), 2);
                @endphp
                <tr>
                    <td>{{ $note->user->last_name }} {{ $note->user->first_name }}</td>
                    <td>{{ $ct }}</td>
                    <td>{{ $ex }}</td>
                    <td class="note-finale">{{ $final }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
