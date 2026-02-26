<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <style>
        body {
            font-family: DejaVu Sans;
            font-size: 11px;
        }

        .header {
            text-align: center;
            margin-bottom: 10px;
        }

        .title {
            font-weight: bold;
            font-size: 14px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 4px;
        }

        .no-border td {
            border: none;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .bold {
            font-weight: bold;
        }

        .section-title {
            background: #ddd;
            font-weight: bold;
            text-align: center;
        }
    </style>
</head>

<body>

    <!-- HEADER -->
    <div class="header">
        <div class="title">HÔPITAL GÉNÉRAL EDITH LUCIE BONGO ONDIMBA</div>
        <div>BULLETIN DE PAIE</div>
        <div>Mois : {{ $remuneration->mois }} {{ $remuneration->annee }}</div>
    </div>

    <br>

    <!-- INFORMATIONS AGENT -->
    <table>
        <tr>
            <td><strong>Nom :</strong> {{ $remuneration->agent->nomComplet }}</td>
            <td><strong>Matricule :</strong> {{ $remuneration->agent->matricule }}</td>
        </tr>
        <tr>
            <td><strong>Catégorie :</strong> {{ $remuneration->agent->categorie }}</td>
            <td><strong>Echelon :</strong> {{ $remuneration->agent->echelon }}</td>
        </tr>
        <tr>
            <td><strong>Fonction :</strong> {{ $remuneration->agent->fonction }}</td>
            <td><strong>Date d’embauche :</strong> {{ $remuneration->agent->date_embauche }}</td>
        </tr>
    </table>

    <br>

    <!-- TABLEAU SALAIRE -->
    <table>
        <thead>
            <tr class="section-title">
                <th>LIBELLÉ</th>
                <th>GAINS</th>
                <th>RETENUES</th>
            </tr>
        </thead>
        <tbody>

            <tr>
                <td>Salaire de base</td>
                <td class="text-right">
                    {{ number_format($remuneration->salaire_base, 0, ',', ' ') }}
                </td>
                <td></td>
            </tr>

            <tr>
                <td>Prime ancienneté</td>
                <td class="text-right">
                    {{ number_format($remuneration->prime_anciennete ?? 0, 0, ',', ' ') }}
                </td>
                <td></td>
            </tr>

            <tr class="bold">
                <td>BRUT</td>
                <td class="text-right">
                    {{ number_format($remuneration->brut ?? 0, 0, ',', ' ') }}
                </td>
                <td></td>
            </tr>

            <tr>
                <td>CNSS</td>
                <td></td>
                <td class="text-right">
                    {{ number_format($remuneration->cnss ?? 0, 0, ',', ' ') }}
                </td>
            </tr>

            <tr>
                <td>IRPP</td>
                <td></td>
                <td class="text-right">
                    {{ number_format($remuneration->irpp ?? 0, 0, ',', ' ') }}
                </td>
            </tr>

            <tr>
                <td>TUS</td>
                <td></td>
                <td class="text-right">
                    {{ number_format($remuneration->tus ?? 0, 0, ',', ' ') }}
                </td>
            </tr>

            <tr class="bold">
                <td>NET A PAYER</td>
                <td colspan="2" class="text-right">
                    {{ number_format($remuneration->net ?? 0, 0, ',', ' ') }}
                </td>
            </tr>

        </tbody>
    </table>

    <br><br>

    <!-- SIGNATURES -->
    <table class="no-border">
        <tr>
            <td class="text-center">L’Employé</td>
            <td class="text-center">L’Employeur</td>
        </tr>
    </table>

</body>

</html>
