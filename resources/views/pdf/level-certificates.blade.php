<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Certificats de scolarité - {{ $level->name }}</title>
    <style>
        /* 1. Définition de marges physiques strictes pour cadrer le document globalement */
        @page {
            size: A4 portrait;
            margin: 20mm 15mm 20mm 15mm;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DejaVu Sans', 'Arial', sans-serif;
            background: white;
            color: #1e293b;
            line-height: 1.6;
            width: 100%;
        }

        /* ─── GESTION DES PAGES MULTIPLES ───────────────────────────── */
        .page-break {
            page-break-after: always;
        }

        /* Évite d'ajouter une page blanche inutile à la toute fin du PDF */
        .page-break:last-child {
            page-break-after: avoid;
        }

        .certificate {
            width: 96%;
            margin-left: 10px;
            position: relative;
            justify-content: center;
        }

        /* Filigrane de sécurité */
        .watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-30deg);
            text-align: center;
            opacity: 0.035;
            font-size: 60px;
            font-weight: bold;
            color: {{ $school->primary_color ?? '#2563EB' }};
            white-space: nowrap;
            pointer-events: none;
            z-index: 0;
            width: 100%;
        }

        .content {
            position: relative;
            z-index: 1;
            width: 100%;
        }

        /* ─── EN-TÊTE PARFAITEMENT ALIGNÉ (100%) ────────────────────── */
        .header {
            margin-bottom: 30px;
            width: 100%;
        }

        .header-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .logo-cell {
            width: 90px;
            text-align: left;
            vertical-align: middle;
            margin-top: 20px;
        }

        .logo {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
        }

        .title-cell {
            text-align: right;
            vertical-align: middle;
        }

        .school-name {
            font-size: 24px;
            font-weight: bold;
            color: {{ $school->primary_color ?? '#2563EB' }};
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .school-info {
            font-size: 10px;
            color: #64748b;
            margin-top: 4px;
            line-height: 1.4;
        }

        /* ─── TITRE AVEC BORDURES COULEUR SECONDAIRE ────────────────── */
        .doc-title {
            text-align: center;
            margin: 30px 0;
            width: 100%;
        }

        .doc-title h1 {
            display: inline-block;
            font-size: 22px;
            font-weight: bold;
            color: #0f172a;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin: 0;
            padding: 8px 40px;
            border-top: 3px solid {{ $school->secondary_color ?? '#7C3AED' }};
            border-bottom: 3px solid {{ $school->secondary_color ?? '#7C3AED' }};
            background: white;
        }

        /* ─── CORPS DU TEXTE AVEC BLOCAGE DE LARGEUR ───────────── */
        .body-text {
            margin: 15px 0;
            margin-left: 10px;
            line-height: 1.7;
            font-size: 13.5px;
            text-align: justify;
            color: #1e293b;
            width: 95%;
        }

        .body-text p {
            margin-bottom: 10px;
        }

        /* ─── CONTENEUR ÉTUDIANT STABLE ─────────────────────────────── */
        .student-container {
            width: 98%;
            margin: 25px 0;
            background: #f8fafc;
            border-left: 6px solid {{ $school->secondary_color ?? '#7C3AED' }};
            padding: 15px;
            text-align: center;
        }

        .student-name {
            font-size: 22px;
            font-weight: bold;
            color: #000000;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .inscription-text {
            text-align: center;
            font-size: 14px;
            margin: 20px 0;
            color: #1e293b;
            width: 100%;
        }

        /* ─── TABLEAU DES INFORMATIONS STABLE ────────────────── */
        .info-table {
            width: 90%;
            margin: 25px 0;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .info-table td {
            padding: 12px 6px;
            border-bottom: 1px solid {{ $school->secondary_color ?? '#7C3AED' }}20;
            font-size: 13px;
            vertical-align: middle;
        }

        /* Distribution exacte des colonnes (20% / 30% / 20% / 30%) */
        .w-label { width: 20%; font-weight: bold; color: #475569; text-transform: uppercase; }
        .w-value { width: 30%; color: #000000; font-weight: bold; }

        /* ─── STRUCTURE PIED DE PAGE : STRUCTURE ALIGNÉE ─────────────── */
        .footer-layout-table {
            width: 97%;
            border-collapse: collapse;
            margin-top: 40px;
            margin-left: 5px;
            table-layout: fixed;
        }

        .footer-layout-table td {
            padding: 0;
            vertical-align: bottom;
        }

        .qr-cell {
            width: 40%;
            text-align: left;
            margin-left: 10px;
        }

        .signature-cell {
            width: 60%;
            text-align: right;
        }

        .qr-box {
            display: inline-block;
            text-align: center;
        }

        .qr-code {
            width: 85px;
            height: 85px;
            border: 1px solid #cbd5e1;
            padding: 5px;
            background: white;
        }

        .qr-text {
            font-size: 7.5px;
            color: #64748b;
            margin-top: 5px;
        }

        .signature-box {
            display: inline-block;
            width: 280px;
            text-align: center;
        }

        .signature-line {
            font-size: 14px;
            font-weight: bold;
            color: #000000;
        }

        .signature-title {
            font-size: 11px;
            color: #64748b;
            margin-top: 4px;
            margin-bottom: 60px; /* Espace pour le tampon physique */
        }

        .signature-date {
            font-size: 11px;
            color: #1e293b;
            font-style: italic;
            border-top: 1px solid #94a3b8;
            padding-top: 6px;
        }

        /* ─── TEXTES TOUT EN BAS ────────────────────────────────────── */
        .footer {
            margin-top: 50px;
            text-align: center;
            font-size: 9px;
            color: #94a3b8;
            border-top: 1px solid #e2e8f0;
            padding-top: 12px;
            width: 100%;
        }

        .reference {
            font-size: 8px;
            color: #94a3b8;
            text-align: center;
            margin-top: 4px;
            width: 100%;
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

@foreach($studentsWithQr as $item)
    @php
        $student = $item['student'];
        $registration = $item['registration'];
        $qrCodeBase64 = $item['qrCodeBase64'];
    @endphp

    <div class="certificate page-break">
        <div class="watermark">{{ strtoupper($school->name ?? 'CERTIFICAT') }}</div>

        <div class="content">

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
                            <div class="school-name">{{ strtoupper($school->name ?? 'SHELBY ACADEMY') }}</div>
                            <div class="school-info">
                                {{ $school->address ?? 'Douala Port' }}<br>
                                Tél: {{ $school->phone ?? '+237659666110' }} | Email: {{ $school->email ?? 'lioneltala93230@gmail.com' }}
                            </div>
                        </td>
                    </tr>
                </table>
            </div>

            <div class="doc-title">
                <h1>CERTIFICAT DE SCOLARITÉ</h1>
            </div>

            <div class="body-text">
                <p>Je soussigné(e), <strong>Le Directeur Général</strong>, responsable de l'établissement d'enseignement supérieur <strong>{{ $school->name ?? 'Shelby Academy' }}</strong>, certifie par la présente que l'étudiant(e) :</p>
            </div>

            <div class="student-container">
                <div class="student-name">
                    {{ strtoupper($student->last_name) }} {{ $student->first_name }}
                </div>
            </div>

            <div class="inscription-text">
                est régulièrement inscrit(e) au sein de notre institution pour le compte de l'année académique <strong>{{ $registration?->academicYear->name ?? '2026-2027' }}</strong>.
            </div>

            <table class="info-table">
                <tr>
                    <td class="w-label">Matricule</td>
                    <td class="w-value">{{ $student->matricule }}</td>
                    <td class="w-label">Né(e) le</td>
                    <td class="w-value">{{ $student->birth_date ? \Carbon\Carbon::parse($student->birth_date)->format('d/m/Y') : '-' }}</td>
                </tr>
                <tr>
                    <td class="w-label">Filière</td>
                    <td class="w-value">{{ $registration?->program->name ?? '-' }}</td>
                    <td class="w-label">Lieu</td>
                    <td class="w-value">{{ $student->birth_place ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="w-label">Niveau</td>
                    <td class="w-value">{{ $registration?->level->name ?? '-' }}</td>
                    <td class="w-label">Sexe</td>
                    <td class="w-value">{{ $student->sexe ?? '-' }}</td>
                </tr>
            </table>

            <div class="body-text">
                <p>L'intéressé(e) est à ce titre autorisé(e) à fréquenter et à participer à l'ensemble des activités académiques liées à son cycle d'études.</p>
                <p>En foi de quoi, ce certificat lui est délivré pour servir et valoir ce que de droit.</p>
            </div>

            <table class="footer-layout-table">
                <tr>
                    <td class="qr-cell">
                        @if($qrCodeBase64)
                            <div class="qr-box">
                                <img src="{{ $qrCodeBase64 }}" class="qr-code" alt="QR Code">
                                <div class="qr-text">[] Scanner pour vérifier</div>
                            </div>
                        @endif
                    </td>

                    <td class="signature-cell">
                        <div class="signature-box">
                            <div class="signature-line">
                                Le Directeur Général
                            </div>
                            <div class="signature-title">Cachet et signature du centre</div>

                            <div class="signature-date">
                                Fait à {{ $school->city ?? 'Douala' }}, le {{ \Carbon\Carbon::parse($date)->format('d/m/Y') }}
                            </div>
                        </div>
                    </td>
                </tr>
            </table>

            <div class="footer">
                Merci de faire confiance à notre centre de formation
            </div>

            <div class="reference">
                Document certifié électroniquement — Vérifiable par QR code — Réf: {{ $student->matricule }}
            </div>

        </div>
    </div>
@endforeach

</body>
</html>
