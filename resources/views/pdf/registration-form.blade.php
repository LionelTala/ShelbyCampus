<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Fiche d'inscription - {{ $student->matricule }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            line-height: 1.3;
            margin: 15px;
            color: #333;
        }

        /* En-tête avec logo à gauche et infos à droite */
        .header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
            border-bottom: 3px solid #2563EB;
            padding-bottom: 10px;
        }
        .header-table td {
            vertical-align: middle;
        }
        .logo-cell {
            width: 100px;
            text-align: left;
        }
        .logo {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #2563EB;
            background-color: white;
        }
        .info-cell {
            text-align: right;
        }
        .school-name {
            font-size: 16px;
            font-weight: bold;
            color: #2563EB;
        }
        .school-info {
            font-size: 9px;
            color: #666;
            margin-top: 3px;
        }

        /* Titre */
        .title {
            font-size: 14px;
            font-weight: bold;
            text-align: center;
            margin: 10px 0;
            text-decoration: underline;
            color: #1e40af;
        }

        /* Sections */
        .section {
            margin-bottom: 12px;
            page-break-inside: avoid;
        }
        .section-title {
            font-size: 11px;
            font-weight: bold;
            background-color: #f0f9ff;
            padding: 5px 8px;
            margin-bottom: 8px;
            border-left: 3px solid #2563EB;
            color: #1e40af;
        }

        /* Tableaux pour les infos */
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 8px;
        }
        .info-table td {
            padding: 4px;
            vertical-align: top;
        }
        .info-label {
            font-weight: bold;
            width: 110px;
            color: #555;
            font-size: 10px;
        }
        .info-value {
            color: #333;
            font-size: 10px;
        }

        /* Photo étudiant - TAILLE AUGMENTÉE */
        .photo-frame {
            width: 120px;
            text-align: center;
            padding: 5px;
        }
        .student-photo {
            width: 110px;
            height: 130px;
            border-radius: 5px;
            object-fit: cover;
            border: 1px solid #ccc;
        }
        .photo-label {
            font-size: 8px;
            color: #999;
            margin-top: 5px;
        }
        .no-photo {
            width: 110px;
            height: 130px;
            border-radius: 5px;
            background-color: #f5f5f5;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #bbb;
            font-size: 11px;
            border: 1px solid #ddd;
        }

        /* Deux colonnes */
        .two-columns {
            width: 100%;
            margin-bottom: 12px;
        }
        .two-columns td {
            width: 50%;
            vertical-align: top;
        }
        .left-col {
            padding-right: 10px;
        }
        .right-col {
            padding-left: 10px;
        }

        /* Frais scolarité en ligne */
        .fees-table {
            width: 100%;
            border-collapse: collapse;
        }
        .fees-table td {
            padding: 4px;
            width: 33%;
        }

        /* Signatures */
        .signatures-table {
            width: 100%;
            margin-top: 25px;
            margin-bottom: 15px;
            border-collapse: collapse;
        }
        .signatures-table td {
            width: 50%;
            text-align: center;
            vertical-align: bottom;
            padding: 0 20px;
        }
        .signature-line {
            border-top: 1px solid #333;
            margin-top: 35px;
            padding-top: 8px;
            font-size: 9px;
        }
        .signature-date {
            font-size: 8px;
            color: #666;
            margin-top: 5px;
        }

        /* QR Code en bas à droite */
        .footer-info {
            width: 100%;
            margin-top: 15px;
            border-top: 1px solid #ccc;
            padding-top: 10px;
        }
        .footer-table {
            width: 100%;
            border-collapse: collapse;
        }
        .footer-table td {
            vertical-align: middle;
        }
        .qr-cell {
            width: 90px;
            text-align: center;
        }
        .qr-code {
            width: 80px;
            height: 80px;
        }
        .verification-text {
            font-size: 8px;
            color: #999;
            text-align: center;
            margin-top: 5px;
        }
        .footer-text {
            font-size: 8px;
            color: #666;
            text-align: left;
        }

        /* Footer fixe */
        .fixed-footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 8px;
            color: #999;
            border-top: 1px solid #ccc;
            padding-top: 6px;
            background-color: white;
        }

        @page {
            margin: 15px;
        }
    </style>
</head>
<body>

    <!-- En-tête avec logo rond à gauche et infos à droite -->
    <table class="header-table">
        <tr>
            <td class="logo-cell">
                @if($school && $school->logo && Storage::disk('public')->exists($school->logo))
                    <img src="{{ storage_path('app/public/' . $school->logo) }}" class="logo" alt="Logo">
                @else
                    <div class="logo" style="background: linear-gradient(135deg, #2563EB, #7C3AED); display: flex; align-items: center; justify-content: center; color: white; font-size: 28px; font-weight: bold;">
                        S
                    </div>
                @endif
            </td>
            <td class="info-cell">
                <div class="school-name">{{ $school->name ?? 'Centre de Formation' }}</div>
                <div class="school-info">
                    {{ $school->address ?? '' }}<br>
                    Tél: {{ $school->phone ?? '' }} - Email: {{ $school->email ?? '' }}
                </div>
            </td>
        </tr>
    </table>

    <!-- Titre -->
    <div class="title">FICHE D'INSCRIPTION</div>

    <!-- Section Informations étudiant -->
    <div class="section">
        <div class="section-title">INFORMATIONS ÉTUDIANT</div>
        <table class="info-table">
            <tr>
                <td style="width: 65%; vertical-align: top;">
                    <table class="info-table">
                        <tr><td class="info-label">Matricule :</td><td class="info-value"><strong>{{ $student->matricule }}</strong></td></tr>
                        <tr><td class="info-label">Nom complet :</td><td class="info-value">{{ $student->first_name }} {{ $student->last_name }}</td></tr>
                        <tr><td class="info-label">Date naissance :</td><td class="info-value">{{ \Carbon\Carbon::parse($student->birth_date)->format('d/m/Y') }}</td></tr>
                        <tr><td class="info-label">Lieu naissance :</td><td class="info-value">{{ $student->birth_place ?? '-' }}</td></tr>
                        <tr><td class="info-label">Téléphone :</td><td class="info-value">{{ $student->phone ?? '-' }}</td></tr>
                        <tr><td class="info-label">Email :</td><td class="info-value">{{ $student->email ?? '-' }}</td></tr>
                        <tr><td class="info-label">Adresse :</td><td class="info-value">{{ $student->address ?? '-' }}</td></tr>
                    </table>
                </td>
                <td style="width: 35%; text-align: center; vertical-align: top;">
                    <div class="photo-frame">
                        @if($student->photo && Storage::disk('public')->exists($student->photo))
                            <img src="{{ storage_path('app/public/' . $student->photo) }}" class="student-photo" alt="Photo">
                        @else
                            <div class="no-photo">
                                <span>📷<br>Pas de photo</span>
                            </div>
                        @endif
                        <div class="photo-label">Photo d'identité</div>
                    </div>
                </td>
            </tr>
        </table>
    </div>

    <!-- Deux colonnes : Parent et Inscription -->
    <table class="two-columns">
        <tr>
            <td class="left-col">
                <div class="section-title">PARENT / TUTEUR</div>
                <table class="info-table">
                    <tr><td class="info-label">Nom :</td><td class="info-value">{{ $student->parent_name ?? '-' }}</td></tr>
                    <tr><td class="info-label">Téléphone :</td><td class="info-value">{{ $student->parent_phone ?? '-' }}</td></tr>
                </table>
            </td>
            <td class="right-col">
                <div class="section-title">INFORMATIONS INSCRIPTION</div>
                <table class="info-table">
                    <tr><td class="info-label">Formation :</td><td class="info-value"><strong>{{ $program->name }}</strong> ({{ $program->shortcode }})</td></tr>
                    <tr><td class="info-label">Niveau :</td><td class="info-value">{{ $level->name }}</td></tr>
                    <tr><td class="info-label">Année académique :</td><td class="info-value">{{ $academic_year->name }}</td></tr>
                    <tr><td class="info-label">Date inscription :</td><td class="info-value">{{ \Carbon\Carbon::parse($registration->registration_date)->format('d/m/Y') }}</td></tr>
                    <tr><td class="info-label">N° inscription :</td><td class="info-value">{{ $registration->registration_number }}</td></tr>
                </table>
            </td>
        </tr>
    </table>

    <!-- Frais de scolarité -->
    <div class="section">
        <div class="section-title">FRAIS DE SCOLARITÉ</div>
        <table class="fees-table">
            <tr>
                <td><span class="info-label">Montant total :</span></td>
                <td><strong>{{ number_format($level->tuition_fee ?? 0, 0, ',', ' ') }} FCFA</strong></td>
                <td></td>
            </tr>
            <tr>
                <td><span class="info-label">Montant payé :</span></td>
                <td>{{ number_format($registration->amount_paid, 0, ',', ' ') }} FCFA</td>
                <td></td>
            </tr>
            <tr>
                <td><span class="info-label">Reste à payer :</span></td>
                <td><strong style="color: #e67e22;">{{ number_format($registration->remaining_amount, 0, ',', ' ') }} FCFA</strong></td>
                <td></td>
            </tr>
        </table>
    </div>

    <!-- Signatures -->
    <table class="signatures-table">
        <tr>
            <td>
                <div class="signature-line">Signature de l'étudiant</div>
                <div class="signature-date">(Précédé de la mention "lu et approuvé")</div>
            </td>
            <td>
                <div class="signature-line">Cachet et signature du centre</div>
                <div class="signature-date">Fait à {{ $school->address ?? 'Douala' }}, le {{ $date->format('d/m/Y') }}</div>
            </td>
        </tr>
    </table>

    <!-- QR Code et informations de vérification -->
    <!-- QR Code et informations de vérification -->
    <div class="footer-info">
        <table class="footer-table">
            <tr>
                <td class="footer-text">
                    <strong>🔒 Document sécurisé</strong><br>
                    Ce document peut être vérifié en scannant le QR code<br>
                    ou en contactant le centre aux coordonnées ci-dessus.
                </td>
                <td class="qr-cell">
                    @if(isset($qrCodeBase64) && $qrCodeBase64)
                        <img src="{{ $qrCodeBase64 }}"
                            class="qr-code"
                            alt="QR Code"
                            style="width: 80px; height: 80px;">

                        <div class="verification-text">📱 Scanner pour vérifier</div>
                    @else
                        <div class="no-qrcode" style="width: 80px; height: 80px; border: 1px solid #ccc; display: flex; align-items: center; justify-content: center; flex-direction: column; background: #f9f9f9;">
                            <span style="font-size: 20px;">🔒</span>
                            <span style="font-size: 7px; text-align: center;">Document<br>sécurisé</span>
                        </div>
                    @endif
                </td>
            </tr>
        </table>
    </div>

    <!-- Footer -->
    <div class="fixed-footer">
        {{ $school->footer_text ?? 'Merci de faire confiance à notre centre de formation' }}
    </div>

</body>
</html>
