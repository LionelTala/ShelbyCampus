<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Vérification de document - ShelbyCampus</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: linear-gradient(135deg, #2563EB, #7C3AED);
            margin: 0;
            padding: 20px;
        }
        .card {
            background: white;
            border-radius: 20px;
            padding: 35px;
            max-width: 550px;
            width: 100%;
            text-align: center;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        }
        .success-icon {
            font-size: 70px;
            color: #22c55e;
            margin-bottom: 20px;
        }
        .title {
            font-size: 26px;
            font-weight: bold;
            margin-bottom: 10px;
            color: #1e40af;
        }
        .subtitle {
            font-size: 15px;
            color: #666;
            margin-bottom: 25px;
        }
        .info {
            text-align: left;
            background: #f5f5f5;
            padding: 20px;
            border-radius: 12px;
            margin: 20px 0;
        }
        .info-item {
            margin-bottom: 14px;
            font-size: 15px;
            display: flex;
            align-items: baseline;
            flex-wrap: wrap;
        }
        .label {
            font-weight: bold;
            color: #2563EB;
            width: 140px;
            display: inline-block;
        }
        .value {
            color: #333;
            flex: 1;
        }
        .badge {
            display: inline-block;
            padding: 5px 14px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
        }
        .badge-registration { background: #dbeafe; color: #1e40af; }
        .badge-payment { background: #dcfce7; color: #166534; }
        .badge-transcript { background: #fef3c7; color: #92400e; }
        .badge-certificate { background: #e0e7ff; color: #3730a3; }
        .badge-card { background: #f3e8ff; color: #6b21a8; }

        .amount {
            font-size: 20px;
            font-weight: bold;
            color: #e67e22;
        }
        .footer {
            margin-top: 25px;
            font-size: 13px;
            color: #666;
            border-top: 1px solid #eee;
            padding-top: 18px;
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="success-icon">✅</div>
        <div class="title">Document authentique</div>
        <p class="subtitle">Ce document a été émis par ShelbyCampus et n'a pas été falsifié.</p>

        <div class="info">
            @switch($documentType)
                @case('registration')
                    <div class="info-item">
                        <span class="label">Type :</span>
                        <span class="value"><span class="badge badge-registration">Fiche d'inscription</span></span>
                    </div>
                    <div class="info-item">
                        <span class="label">Matricule :</span>
                        <span class="value">{{ $document['matricule'] ?? '-' }}</span>
                    </div>
                    <div class="info-item">
                        <span class="label">Étudiant :</span>
                        <span class="value">{{ $document['name'] ?? '-' }}</span>
                    </div>
                    <div class="info-item">
                        <span class="label">Formation :</span>
                        <span class="value">{{ $document['program'] ?? '-' }} ({{ $document['program_code'] ?? '-' }})</span>
                    </div>
                    <div class="info-item">
                        <span class="label">Niveau :</span>
                        <span class="value">{{ $document['level'] ?? '-' }}</span>
                    </div>
                    <div class="info-item">
                        <span class="label">N° inscription :</span>
                        <span class="value">{{ $document['registration_number'] ?? '-' }}</span>
                    </div>
                    <div class="info-item">
                        <span class="label">Date inscription :</span>
                        <span class="value">{{ $document['registration_date'] ?? '-' }}</span>
                    </div>
                    @break

                @case('payment')
                    <div class="info-item">
                        <span class="label">Type :</span>
                        <span class="value"><span class="badge badge-payment">Reçu de paiement</span></span>
                    </div>
                    <div class="info-item">
                        <span class="label">N° Reçu :</span>
                        <span class="value"><strong>{{ $document['payment_number'] ?? '-' }}</strong></span>
                    </div>
                    <div class="info-item">
                        <span class="label">Matricule :</span>
                        <span class="value">{{ $document['matricule'] ?? '-' }}</span>
                    </div>
                    <div class="info-item">
                        <span class="label">Étudiant :</span>
                        <span class="value">{{ $document['name'] ?? '-' }}</span>
                    </div>
                    <div class="info-item">
                        <span class="label">Formation :</span>
                        <span class="value">{{ $document['program'] ?? '-' }}</span>
                    </div>
                    <div class="info-item">
                        <span class="label">Niveau :</span>
                        <span class="value">{{ $document['level'] ?? '-' }}</span>
                    </div>
                    <div class="info-item">
                        <span class="label">Montant :</span>
                        <span class="value amount">{{ number_format($document['amount'] ?? 0, 0, ',', ' ') }} FCFA</span>
                    </div>
                    <div class="info-item">
                        <span class="label">Reste à payer :</span>
                        <span class="value">{{ number_format($document['remaining'] ?? 0, 0, ',', ' ') }} FCFA</span>
                    </div>
                    <div class="info-item">
                        <span class="label">Date paiement :</span>
                        <span class="value">{{ $document['payment_date'] ?? '-' }}</span>
                    </div>
                    <div class="info-item">
                        <span class="label">Enregistré par :</span>
                        <span class="value">{{ $document['recorded_by'] ?? '-' }}</span>
                    </div>
                    @break

                @case('transcript')
                    <div class="info-item">
                        <span class="label">Type :</span>
                        <span class="value"><span class="badge badge-transcript">Relevé de notes</span></span>
                    </div>
                    <div class="info-item">
                        <span class="label">Matricule :</span>
                        <span class="value">{{ $document['matricule'] ?? '-' }}</span>
                    </div>
                    <div class="info-item">
                        <span class="label">Étudiant :</span>
                        <span class="value">{{ $document['name'] ?? '-' }}</span>
                    </div>
                    <div class="info-item">
                        <span class="label">Moyenne générale :</span>
                        <span class="value amount">{{ number_format($document['average'] ?? 0, 2) }}/20</span>
                    </div>
                    <div class="info-item">
                        <span class="label">Année Académique :</span>
                        <span class="value">{{ $document['academic_year'] ?? '-' }}</span>
                    </div>
                    @break

                @case('certificate')
                    <div class="info-item">
                        <span class="label">Type :</span>
                        <span class="value"><span class="badge badge-certificate">Attestation de scolarité</span></span>
                    </div>
                    <div class="info-item">
                        <span class="label">Matricule :</span>
                        <span class="value">{{ $document['matricule'] ?? '-' }}</span>
                    </div>
                    <div class="info-item">
                        <span class="label">Étudiant :</span>
                        <span class="value"><strong>{{ $document['name'] ?? '-' }}</strong></span>
                    </div>
                    <div class="info-item">
                        <span class="label">Filière :</span>
                        <span class="value">{{ $document['program_name'] ?? $document['program'] ?? '-' }}</span>
                    </div>
                    <div class="info-item">
                        <span class="label">Niveau :</span>
                        <span class="value">{{ $document['level'] ?? '-' }}</span>
                    </div>
                    <div class="info-item">
                        <span class="label">Année Académique :</span>
                        <span class="value">{{ $document['academic_year'] ?? '-' }}</span>
                    </div>
                    <div class="info-item">
                        <span class="label">Établissement :</span>
                        <span class="value">{{ $document['school'] ?? '-' }}</span>
                    </div>
                    @break

                @case('student_card')
                    <div class="info-item">
                        <span class="label">Type :</span>
                        <span class="value"><span class="badge badge-card">Carte d'étudiant</span></span>
                    </div>
                    <div class="info-item">
                        <span class="label">Matricule :</span>
                        <span class="value"><strong>{{ $document['matricule'] ?? '-' }}</strong></span>
                    </div>
                    <div class="info-item">
                        <span class="label">Étudiant :</span>
                        <span class="value">{{ $document['name'] ?? '-' }}</span>
                    </div>
                    <div class="info-item">
                        <span class="label">Filière / Code :</span>
                        <span class="value">{{ $document['program'] ?? '-' }}</span>
                    </div>
                    <div class="info-item">
                        <span class="label">Niveau d'études :</span>
                        <span class="value">{{ $document['level'] ?? '-' }}</span>
                    </div>
                    <div class="info-item">
                        <span class="label">Année Validité :</span>
                        <span class="value">{{ $document['academic_year'] ?? '-' }}</span>
                    </div>
                    @break
            @endswitch
        </div>

        <div class="footer">
            Document certifié par ShelbyCampus<br>
            <small>Vérification effectuée le {{ now()->format('d/m/Y à H:i') }}</small>
        </div>
    </div>
</body>
</html>
