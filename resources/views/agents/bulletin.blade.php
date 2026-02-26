<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Bulletin de Paie</title>
    <style>
        body {
            font-family: DejaVu Sans;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        td,
        th {
            border: 1px solid black;
            padding: 5px;
        }
    </style>
</head>

<body>

    <h2 style="text-align:center;">BULLETIN DE PAIE</h2>

    <table>
        <tr>
            <th>Matricule</th>
            <td>{{ $agent->matricule }}</td>
        </tr>
        <tr>
            <th>Nom</th>
            <td>{{ $agent->nom }} {{ $agent->prenoms }}</td>
        </tr>
        <tr>
            <th>Poste</th>
            <td>{{ $agent->poste }}</td>
        </tr>
        <tr>
            <th>Salaire de Base</th>
            <td>{{ number_format($agent->salaire_base, 0, ',', ' ') }} FCFA</td>
        </tr>
    </table>

</body>

</html>
