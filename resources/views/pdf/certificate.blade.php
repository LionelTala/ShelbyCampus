<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Certificat de scolarité - {{ $student->matricule }}</title>
    <style>
        @page {
            size: A4;
            margin: 0;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DejaVu Sans', 'Arial', sans-serif;
            background: white;
        }

        .certificate {
            width: 100%;
            min-height: 297mm;
            position: relative;
            background: white;
        }

        /* Filigrane de sécurité */
        .watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-30deg);
            text-align: center;
            opacity: 0.04;
            font-size: 100px;
            font-weight: bold;
            color: {{ $school->primary_color ?? '#2563EB' }};
            white-space: nowrap;
            pointer-events: none;
            z-index: 0;
        }

        /* Contenu principal */
        .content {
            padding: 35px 40px;
            position: relative;
            z-index: 1;
        }

        /* ─── EN-TÊTE AVEC CADRE ─────────────────────────────────────── */
        .header {
            margin-bottom: 30px;
        }

        .header-table {
            width: 100%;
            border-collapse: collapse;
        }

        .logo-cell {
            width: 100px;
            text-align: left;
        }

        .logo {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid {{ $school->primary_color ?? '#2563EB' }};
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .title-cell {
            text-align: right;
        }

        .school-name {
            font-size: 20px;
            font-weight: bold;
            color: {{ $school->primary_color ?? '#2563EB' }};
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .school-info {
            font-size: 9px;
            color: #64748b;
            margin-top: 5px;
        }

        /* ─── TITRE DU DOCUMENT AVEC BORDURE ──────────────────────────── */
        .doc-title {
            text-align: center;
            margin: 30px 0 25px;
        }

        .doc-title h1 {
            display: inline-block;
            font-size: 22px;
            font-weight: bold;
            color: {{ $school->primary_color ?? '#1e40af' }};
            text-transform: uppercase;
            letter-spacing: 3px;
            margin: 0;
            padding: 10px 35px;
            border-top: 3px solid {{ $school->primary_color ?? '#2563EB' }};
            border-bottom: 3px solid {{ $school->primary_color ?? '#2563EB' }};
            background: white;
            position: relative;
        }

        .doc-title h1::before {
            content: "★";
            position: absolute;
            left: 8px;
            top: 50%;
            transform: translateY(-50%);
            color: #f59e0b;
            font-size: 14px;
        }

        .doc-title h1::after {
            content: "★";
            position: absolute;
            right: 8px;
            top: 50%;
            transform: translateY(-50%);
            color: #f59e0b;
            font-size: 14px;
        }

        /* ─── CORPS DU TEXTE ─────────────────────────────────────────── */
        .body-text {
            margin: 20px 0;
            line-height: 1.8;
            font-size: 12px;
            text-align: justify;
            color: #334155;
        }

        /* ─── NOM DE L'ÉTUDIANT EN ÉVIDENCE ──────────────────────────── */
        .student-name {
            font-size: 24px;
            font-weight: bold;
            text-align: center;
            margin: 25px 0;
            padding: 12px;
            background: linear-gradient(135deg, {{ $school->primary_color ?? '#2563EB' }}08, {{ $school->secondary_color ?? '#7C3AED' }}08);
            border-left: 5px solid {{ $school->primary_color ?? '#2563EB' }};
            border-right: 5px solid {{ $school->secondary_color ?? '#7C3AED' }};
            color: {{ $school->primary_color ?? '#1e40af' }};
            letter-spacing: 1px;
        }

        /* ─── TABLEAU DES INFORMATIONS ───────────────────────────────── */
        .info-table {
            width: 90%;
            margin: 25px auto;
            border-collapse: collapse;
            background: #f8fafc;
            border-radius: 12px;
            overflow: hidden;
        }

        .info-table td {
            padding: 12px 15px;
            border-bottom: 1px solid #e2e8f0;
        }

        .info-table tr:last-child td {
            border-bottom: none;
        }

        .info-label {
            font-weight: bold;
            width: 130px;
            color: {{ $school->primary_color ?? '#2563EB' }};
            background: #f1f5f9;
        }

        .info-value {
            color: #1e293b;
            font-weight: 500;
        }

        /* ─── CADRE D'ATTESTATION ────────────────────────────────────── */
        .attestation-box {
            background: linear-gradient(135deg, {{ $school->primary_color ?? '#2563EB' }}05, {{ $school->secondary_color ?? '#7C3AED' }}05);
            border-left: 4px solid {{ $school->primary_color ?? '#2563EB' }};
            padding: 15px 20px;
            margin: 20px 0;
            border-radius: 8px;
        }

        /* ─── QR CODE À GAUCHE, SIGNATURE À DROITE ───────────────────── */
        .footer-bottom {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-top: 35px;
        }

        .qr-box {
            text-align: center;
        }

        .qr-code {
            width: 85px;
            height: 85px;
            border: 2px solid {{ $school->primary_color ?? '#2563EB' }};
            border-radius: 12px;
            padding: 5px;
        }

        .qr-text {
            font-size: 7px;
            color: {{ $school->primary_color ?? '#2563EB' }};
            margin-top: 5px;
        }

        .signature-box {
            text-align: center;
        }

        .signature-line {
            border-top: 1.5px solid #334155;
            width: 220px;
            padding-top: 8px;
            font-size: 10px;
            font-weight: 500;
            color: #1e293b;
        }

        .signature-title {
            font-size: 9px;
            color: #64748b;
            margin-top: 4px;
        }

        /* ─── FOOTER ─────────────────────────────────────────────────── */
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 8px;
            color: #94a3b8;
            border-top: 1px solid #e2e8f0;
            padding-top: 15px;
        }

        .reference {
            font-size: 7px;
            color: #94a3b8;
            text-align: center;
            margin-top: 8px;
        }
    </style>
</head>
<body>

@php
    $primaryColor = $school->primary_color ?? '#2563EB';
    $secondaryColor = $school->secondary_color ?? '#7C3AED';
    $hasLogo = false;
    if ($school && !empty($school->logo)) {
        try {
            $hasLogo = Storage::disk('public')->exists($school->logo);
        } catch (\Exception $e) {
            $hasLogo = false;
        }
    }
@endphp

<div class="certificate">
    <div class="watermark">{{ strtoupper($school->name ?? 'CERTIFICAT') }}</div>
    <div class="content">

        <!-- ═══ EN-TÊTE ═════════════════════════════════════════════════ -->
        <div class="header">
            <table class="header-table">
                <tr>
                    <td class="logo-cell">
                        @if($hasLogo)
                            <img src="{{ storage_path('app/public/' . $school->logo) }}" class="logo" alt="Logo">
                        @else
                            <div class="logo" style="background: linear-gradient(135deg, {{ $primaryColor }}, {{ $secondaryColor }}); display: flex; align-items: center; justify-content: center; border-radius: 50%;">
                                <span style="color: white; font-size: 32px;">🎓</span>
                            </div>
                        @endif
                    </td>
                    <td class="title-cell">
                        <div class="school-name">{{ strtoupper($school->name ?? 'CENTRE DE FORMATION') }}</div>
                        <div class="school-info">
                            {{ $school->address ?? '' }}<br>
                            📞 {{ $school->phone ?? '' }} | ✉ {{ $school->email ?? '' }}
                        </div>
                    </td>
                </tr>
            </table>
        </div>

        <!-- ═══ TITRE ═══════════════════════════════════════════════════ -->
        <div class="doc-title">
            <h1>CERTIFICAT DE SCOLARITÉ</h1>
        </div>

        <!-- ═══ CORPS ─────────────────────────────────────────────────── -->
        <div class="body-text">
            <p>Je soussigné(e), <strong style="color: {{ $primaryColor }};">{{ $school->director_name ?? 'Le Directeur Général' }}</strong>,
            responsable du centre <strong style="color: {{ $primaryColor }};">{{ $school->name ?? '' }}</strong>,
            certifie que l'étudiant(e) :</p>
        </div>

        <div class="student-name">
            {{ strtoupper($student->last_name) }} {{ $student->first_name }}
        </div>

        <div class="attestation-box">
            <p style="margin: 0;">est régulièrement inscrit(e) à notre établissement pour l'année académique
            <strong style="color: {{ $primaryColor }};">{{ $registration?->academicYear->name ?? date('Y') }}</strong>.</p>
        </div>

        <!-- ═══ INFORMATIONS ──────────────────────────────────────────── -->
        <table class="info-table">
            <tr>
                <td class="info-label">Matricule :</td>
                <td class="info-value"><strong style="color: {{ $primaryColor }};">{{ $student->matricule }}</strong></td>
                <td class="info-label">Date de naissance :</td>
                <td class="info-value">{{ $student->birth_date->format('d/m/Y') }}</td>
            </tr>
            <tr>
                <td class="info-label">Formation :</td>
                <td class="info-value">{{ $registration?->program->name ?? '-' }}</td>
                <td class="info-label">Lieu de naissance :</td>
                <td class="info-value">{{ $student->birth_place ?? '-' }}</td>
            </tr>
            <tr>
                <td class="info-label">Niveau :</td>
                <td class="info-value">{{ $registration?->level->name ?? '-' }}</td>
                <td class="info-label">Sexe :</td>
                <td class="info-value">{{ $student->sexe ?? '-' }}</td>
            </tr>
        </table>

        <div class="body-text">
            <p>L'intéressé(e) remplit toutes les conditions de scolarité et est autorisé(e) à suivre les cours.</p>
            <p>Le présent certificat est délivré pour servir et valoir ce que de droit.</p>
        </div>

        <!-- ═══ BAS DE PAGE (QR à gauche, Signature à droite) ═══════════ -->
        <div class="footer-bottom">
            <div class="qr-box">
                @if(isset($qrCodeBase64))
                    <img src="{{ $qrCodeBase64 }}" class="qr-code" alt="QR Code">
                    <div class="qr-text">🔒 Scanner pour vérifier</div>
                @endif
            </div>
            <div class="signature-box">
                <div class="signature-line">
                    {{ $school->director_name ?? 'Le Directeur Général' }}
                </div>
                <div class="signature-title">Cachet et signature du centre</div>
                <div class="signature-title" style="font-size: 8px; margin-top: 6px;">
                    Fait à {{ $school->city ?? 'Douala' }}, le {{ $date->format('d/m/Y') }}
                </div>
            </div>
        </div>

        <!-- ═══ FOOTER ═══════════════════════════════════════════════════ -->
        <div class="footer">
            {{ $school->footer_text ?? 'Merci de faire confiance à notre centre de formation' }}
        </div>

        <div class="reference">
            Document certifié électroniquement — Vérifiable par QR code
        </div>

    </div>
</div>

</body>
</html>
