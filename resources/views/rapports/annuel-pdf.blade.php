<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Rapport Annuel {{ $annee }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            font-family: "Helvetica", "Arial", sans-serif;
            margin: 20px;
            color: #333;
        }
        header {
            text-align: center;
            margin-bottom: 30px;
        }
        header h1 {
            font-size: 24px;
            color: #0d6efd;
        }
        header p {
            font-size: 14px;
            color: #555;
        }
        .card {
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }
        table {
            margin-top: 20px;
            width: 100%;
            border-collapse: collapse;
        }
        table th, table td {
            border: 1px solid #dee2e6;
            padding: 10px;
            text-align: left;
        }
        table th {
            background-color: #0d6efd;
            color: white;
        }
        footer {
            text-align: center;
            font-size: 12px;
            margin-top: 40px;
            color: #666;
        }
    </style>
</head>
<body>

<header>
    <h1>Rapport Annuel</h1>
    <p>Année : {{ $annee }}</p>
</header>

<div class="container-fluid">

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card text-center text-white bg-success">
                <div class="card-body">
                    <i class="bi bi-currency-dollar fs-2 mb-2"></i>
                    <h5 class="card-title">Recettes</h5>
                    <h4>{{ number_format($recettes, 0, ',', ' ') }} FCFA</h4>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center text-white bg-danger">
                <div class="card-body">
                    <i class="bi bi-cash-stack fs-2 mb-2"></i>
                    <h5 class="card-title">Dépenses</h5>
                    <h4>{{ number_format($depenses, 0, ',', ' ') }} FCFA</h4>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center text-white bg-primary">
                <div class="card-body">
                    <i class="bi bi-graph-up fs-2 mb-2"></i>
                    <h5 class="card-title">Bénéfice</h5>
                    <h4>{{ number_format($benefice, 0, ',', ' ') }} FCFA</h4>
                </div>
            </div>
        </div>
    </div>

    <h4>Détails de l'année</h4>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Type</th>
                <th>Montant (FCFA)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Total Recettes</td>
                <td>{{ number_format($recettes, 0, ',', ' ') }}</td>
            </tr>
            <tr>
                <td>Total Dépenses</td>
                <td>{{ number_format($depenses, 0, ',', ' ') }}</td>
            </tr>
            <tr>
                <td>Bénéfice</td>
                <td>{{ number_format($benefice, 0, ',', ' ') }}</td>
            </tr>
        </tbody>
    </table>

</div>

<footer>
    Généré le {{ date('d/m/Y H:i') }} par le système de gestion clinique
</footer>

</body>
</html>
