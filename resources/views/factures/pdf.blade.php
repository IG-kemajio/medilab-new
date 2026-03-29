<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Facture {{ $facture->id_facture }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 40px;
            border-bottom: 2px solid #0084d6;
            padding-bottom: 20px;
        }
        .header h1 {
            color: #0084d6;
            margin: 0;
        }
        .info-box {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
        }
        .info-section {
            width: 48%;
        }
        .info-section h3 {
            color: #0084d6;
            border-bottom: 1px solid #ddd;
            padding-bottom: 10px;
        }
        .info-section p {
            margin: 8px 0;
            font-size: 13px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        table th {
            background-color: #0084d6;
            color: white;
            padding: 10px;
            text-align: left;
            font-weight: bold;
        }
        table td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }
        table tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .total-section {
            text-align: right;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 2px solid #0084d6;
        }
        .total-section p {
            font-size: 16px;
            margin: 10px 0;
        }
        .total-section .grand-total {
            font-size: 20px;
            font-weight: bold;
            color: #0084d6;
        }
        .footer {
            text-align: center;
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            font-size: 12px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>🏥 FACTURE mediLAB</h1>
        <p>Facture #{{ $facture->id_facture }}</p>
    </div>

    <div class="info-box">
        <div class="info-section">
            <h3>Information Facture</h3>
            <p><strong>Date :</strong> {{ $facture->date_facture ? $facture->date_facture->format('d/m/Y') : 'N/A' }}</p>
            <p><strong>Montant Total :</strong> {{ number_format($facture->montant_total ?? 0, 2) }} XAF</p>
            <p><strong>Statut :</strong> {{ $facture->statut ?? 'N/A' }}</p>
        </div>

        <div class="info-section">
            <h3>Détails Patient</h3>
            <p><strong>Nom :</strong> {{ $facture->patient->nom ?? 'N/A' }} {{ $facture->patient->prenom ?? '' }}</p>
            <p><strong>Email :</strong> {{ $facture->patient->email ?? 'N/A' }}</p>
            <p><strong>Téléphone :</strong> {{ $facture->patient->telephone ?? 'N/A' }}</p>
        </div>
    </div>

    <div class="total-section">
        <p><strong>Montant Total TTC :</strong> {{ number_format($facture->montant_total ?? 0, 2) }} XAF</p>
        <p class="grand-total">À PAYER : {{ number_format($facture->montant_total ?? 0, 2) }} XAF</p>
    </div>

    <div class="footer">
        <p>Facture générée le {{ now()->format('d/m/Y à H:i') }}</p>
        <p>mediLAB - Gestion Médicale © 2026</p>
    </div>
</body>
</html>
