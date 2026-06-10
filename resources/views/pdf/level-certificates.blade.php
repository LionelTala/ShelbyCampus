<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Certificats de scolarité - {{ $level->name }}</title>
    <style>
        @page {
            size: A4;
            margin: 15mm;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DejaVu Sans', 'Arial', sans-serif;
            font-size: 10px;
            line-height: 1.4;
            color: #1a1a2e;
            background: white;
        }

        .certificate {
            border: 1px solid {{ $school->primary_color ?? '#2563EB' }};
            padding: 20px;
            margin-bottom: 25px;
            page-break-after: always;
            background: white;
            position: relative;
        }

        /* ─── EN-TÊTE ───────────────────────────────────────────────── */
        .header {
            text-align: center;
            margin-bottom: 15px;
            border-bottom: 2px solid {{ $school->primary_color ?? '#2563EB' }};
            padding-bottom: 10px;
        }

        .school-name {
            font-size: 16px;
            font-weight: bold;
            color: {{ $school->primary_color ?? '#2563EB' }};
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .school-sub {
            font-size: 9px;
            color: #64748b;
            margin-top: 3px;
        }

        /* ─── TITRE ─────────────────────────────────────────────────── */
        .title {
            display: inline-block;
            font-size: 14px;
            font-weight: bold;
            color: {{ $school->primary_color ?? '#2563EB' }};
            letter-spacing: 2px;
            padding: 6px 25px;
            border-top: 2px solid {{ $school->primary_color ?? '#2563EB' }};
            border-bottom: 2px solid {{ $school->primary_color ?? '#2563EB' }};
            margin: 15px 0;
        }

        /* ─── QR CODE ───────────────────────────────────────────────── */
        .qr-wrapper {
            float: right;
            text-align: center;
            margin-left: 15px;
        }

        .qr-code {
            width: 70px;
            height: 70px;
        }

        .qr-text {
            font-size: 7px;
            color: {{ $school->primary_color ?? '#2563EB' }};
            margin-top: 4px;
        }

        /* ─── CONTENU ───────────────────────────────────────────────── */
        .content {
            margin-top: 15px;
        }

        .greeting {
            font-size: 11px;
            margin-bottom: 10px;
        }

        .student-name {
            font-size: 16px;
            font-weight: bold;
            color: {{ $school->primary_color ?? '#2563EB' }};
            text-align: center;
            margin: 15px 0;
            padding: 8px;
            background: #f0f9ff;
            border-radius: 4px;
        }

        .info-text {
            font-size: 10px;
            margin-bottom: 8px;
            text-align: justify;
        }

        .info-highlight {
            font-weight: bold;
            color: {{ $school->primary_color ?? '#2563EB' }};
        }

        /* ─── SIGNATURES ────────────────────────────────────────────── */
        .signatures {
            display: flex;
            justify-content: space-between;
            margin-top: 25px;
        }

        .signature-box {
            text-align: center;
            width: 200px;
        }

        .signature-line {
            border-top: 1px solid #333;
            margin-top: 30px;
            padding-top: 6px;
            font-size: 9px;
        }

        /* ─── FOOTER ────────────────────────────────────────────────── */
        .footer {
            text-align: center;
            font-size: 8px;
            color: #94a3b8;
            border-top: 1px solid #e2e8f0;
            padding-top: 8px;
            margin-top: 20px;
        }

        .clearfix {
            overflow: auto;
        }
    </style>
</head>
<body>

@php
    $primaryColor = $school->primary_color ?? '#2563EB';
    $secondaryColor = $school->secondary_color ?? '#7C3AED';
@endphp

@foreach($studentsWithQr as $item)
    @php $student = $item['student']; @endphp
    <div class="certificate">

        <!-- EN-TÊTE -->
        <div class="header">
            <div class="school-name">{{ strtoupper($school->name ?? 'INSTITUT DE FORMATION') }}</div>
            <div class="school-sub">{{ $school->address ?? '' }}</div>
            <div class="school-sub">📞 {{ $school->phone ?? '' }} | ✉ {{ $school->email ?? '' }}</div>
        </div>

        <!-- TITRE + QR CODE -->
        <div class="clearfix">
            <div class="qr-wrapper">
                <img src="{{ $item['qrCodeBase64'] }}" class="qr-code" alt="QR Code">
                <div class="qr-text">🔒 Certificat sécurisé</div>
            </div>
            <div style="text-align: center;">
                <div class="title">CERTIFICAT DE SCOLARITÉ</div>
            </div>
        </div>

        <!-- CONTENU -->
        <div class="content">
            <p class="greeting">Je soussigné(e), <span class="info-highlight">{{ $school->director_name ?? 'Le Directeur Général' }}</span>, responsable du centre <span class="info-highlight">{{ $school->name ?? '' }}</span>, certifie que l'étudiant(e) :</p>

            <div class="student-name">{{ strtoupper($student->last_name) }} {{ $student->first_name }}</div>

            <p class="info-text">
                Né(e) le <span class="info-highlight">{{ $student->birth_date->format('d/m/Y') }}</span>,
                matricule <span class="info-highlight">{{ $student->matricule }}</span>,
                est régulièrement inscrit(e) en <span class="info-highlight">{{ $level->name }}</span>
                pour l'année académique <span class="info-highlight">{{ $date->format('Y') }}</span>.
            </p>

            <p class="info-text">
                L'intéressé(e) remplit toutes les conditions de scolarité et est autorisé(e) à suivre les cours.
            </p>

            <p class="info-text">
                Le présent certificat est délivré pour servir et valoir ce que de droit.
            </p>
        </div>

        <!-- SIGNATURES -->
        <div class="signatures">
            <div class="signature-box">
                <div class="signature-line">Signature de l'étudiant</div>
            </div>
            <div class="signature-box">
                <div class="signature-line">Cachet et signature du centre</div>
            </div>
        </div>

        <!-- FOOTER -->
        <div class="footer">
            Délivré le {{ $date->format('d/m/Y') }} — {{ $school->footer_text ?? 'Merci de faire confiance à notre centre de formation' }}
        </div>

    </div>
@endforeach

</body>
</html>
