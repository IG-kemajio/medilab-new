<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dossier Médical {{ $dossier->id_dossier }}</title>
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
        .patient-info {
            background-color: #f9f9f9;
            padding: 20px;
            border-left: 4px solid #0084d6;
            margin-bottom: 30px;
        }
        .patient-info h3 {
            color: #0084d6;
            margin-top: 0;
        }
        .patient-info p {
            margin: 8px 0;
        }
        .section {
            margin-bottom: 30px;
        }
        .section h3 {
            color: #0084d6;
            border-bottom: 2px solid #0084d6;
            padding-bottom: 10px;
        }
        .section-content {
            background-color: #f9f9f9;
            padding: 15px;
            border-radius: 5px;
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
        <h1>📋 DOSSIER MÉDICAL mediLAB</h1>
        <p>Dossier #{{ $dossier->id_dossier }}</p>
    </div>

    <div class="patient-info">
        <h3>Informations Patient</h3>
        <p><strong>Nom :</strong> {{ $dossier->patient->nom ?? 'N/A' }} {{ $dossier->patient->prenom ?? '' }}</p>
        <p><strong>Email :</strong> {{ $dossier->patient->email ?? 'N/A' }}</p>
        <p><strong>Téléphone :</strong> {{ $dossier->patient->telephone ?? 'N/A' }}</p>
        <p><strong>Adresse :</strong> {{ $dossier->patient->adresse ?? 'N/A' }}</p>
        <p><strong>Sexe :</strong> {{ $dossier->patient->sexe ?? 'N/A' }}</p>
    </div>

    <div class="section">
        <h3>Information Médicale</h3>
        <div class="section-content">
            <p>{{ $dossier->information_medical ?? 'Aucune information médicale enregistrée' }}</p>
        </div>
    </div>

    <div class="section">
        <h3>Détails du Dossier</h3>
        <div class="section-content">
            <p><strong>Date de Création :</strong> {{ $dossier->date_creation ? $dossier->date_creation->format('d/m/Y') : 'N/A' }}</p>
        </div>
    </div>

    <div class="footer">
        <p>Dossier généré le {{ now()->format('d/m/Y à H:i') }}</p>
        <p>mediLAB - Gestion Médicale © 2026</p>
    </div>
</body>
</html>
