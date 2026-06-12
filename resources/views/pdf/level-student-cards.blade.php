@php
    // Initialisation sécurisée des variables globales
    $primaryColor   = $school->primary_color   ?? '#000000';
    $secondaryColor = $school->secondary_color  ?? '#f97316';

    $schoolLogoPath = null;
    if (!empty($school->logo)) {
        $p = storage_path('app/public/' . $school->logo);
        if (file_exists($p)) {
            $schoolLogoPath = $p;
        }
    }
@endphp
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Cartes d'étudiants - {{ $level->name }}</title>
    <style>
        @page {
            size: a4 portrait;
            margin: 8mm 5mm;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            background: #ffffff;
            -webkit-print-color-adjust: exact;
        }

        /* Grille principale */
        .grid-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 4mm 5mm;
        }

        .grid-table td.card-cell {
            width: 90mm;
            height: 57mm;
            vertical-align: top;
            padding: 0;
        }

        .page-break {
            page-break-after: always;
        }

        /* Structure de la Carte */
        .card {
            width: 90mm;
            height: 57mm;
            position: relative;
            background: #ffffff;
            border: 0.2mm solid #e2e8f0;
            overflow: hidden;
        }

        .top-stripe {
            position: absolute;
            top: 0;
            left: 0;
            width: 90mm;
            height: 1.5mm;
            background: linear-gradient(90deg, {{ $primaryColor }}, {{ $secondaryColor }});
            z-index: 20;
        }

        /* Header complet */
        .header {
            position: absolute;
            top: 1.5mm;
            left: 0;
            width: 90mm;
            height: 13.5mm;
            background: {{ $primaryColor }};
            z-index: 10;
        }

        .header-logo-box {
            position: absolute;
            top: 1.8mm;
            left: 3mm;
            width: 9.5mm;
            height: 9.5mm;
            border-radius: 50%;
            background: #ffffff;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.8);
        }

        .header-logo-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .header-logo-letter {
            display: block;
            font-size: 9pt;
            font-weight: bold;
            line-height: 9.5mm;
            text-align: center;
            color: {{ $primaryColor }};
        }

        .header-info-box {
            position: absolute;
            top: 1.5mm;
            left: 14.5mm;
            width: 49mm;
        }

        .header-school-name {
            font-size: 7.2pt;
            font-weight: 800;
            color: #ffffff;
            text-transform: uppercase;
            letter-spacing: 0.1px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .header-school-details {
            font-size: 4.2pt;
            color: rgba(255, 255, 255, 0.9);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            margin-top: 0.2mm;
            line-height: 1.2;
        }

        .header-badge-box {
            position: absolute;
            top: 2mm;
            right: 3mm;
            width: 21mm;
            text-align: right;
        }

        .header-badge {
            background: #ffffff;
            border-radius: 2px;
            padding: 0.4mm 1.2mm;
            display: inline-block;
        }

        .header-badge-text {
            font-size: 4pt;
            color: {{ $primaryColor }};
            font-weight: 800;
            text-transform: uppercase;
        }

        .header-year {
            font-size: 4.5pt;
            color: rgba(255, 255, 255, 0.9);
            margin-top: 0.6mm;
            font-weight: bold;
        }

        /* CORPS DE LA CARTE ORIGINAL V2 */
        .body-container {
            margin-top: 15mm;
            width: 90mm;
            height: 30mm;
            padding: 1.5mm 3mm 0 3mm;
        }

        .main-layout-table {
            width: 100%;
            border-collapse: collapse;
        }

        .main-layout-table td {
            padding: 0;
            vertical-align: top;
        }

        .photo-td {
            width: 20mm;
        }

        .photo-frame {
            width: 19.5mm;
            height: 24.5mm;
            border: 1.2px solid {{ $secondaryColor }};
            border-radius: 3px;
            overflow: hidden;
            background: #f8fafc;
        }

        .photo-frame img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .photo-placeholder {
            width: 100%;
            height: 100%;
            line-height: 24.5mm;
            text-align: center;
            font-size: 14pt;
            color: #cbd5e1;
            background: #f1f5f9;
        }

        .student-id-tag {
            font-size: 4.2pt;
            font-weight: bold;
            color: #475569;
            text-align: center;
            margin-top: 0.8mm;
            width: 19.5mm;
            white-space: nowrap;
            overflow: hidden;
        }

        .separator-td {
            width: 3mm;
            text-align: center;
        }

        .vertical-line-sep {
            display: inline-block;
            width: 0.5mm;
            height: 24.5mm;
            background-color: {{ $secondaryColor }};
            opacity: 0.8;
        }

        .infos-td {
            width: 61mm;
        }

        /* Retour au style d'origine avec sécurité pour les noms longs */
        .student-name {
            font-size: 8pt; /* Légèrement réduit pour éviter les coupures abruptes */
            font-weight: 800;
            color: #0f172a;
            text-transform: uppercase;
            padding-bottom: 0.6mm;
            margin-bottom: 1mm;
            border-bottom: 1px dashed #cbd5e1;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            width: 61mm; /* Fixé exactement à la largeur de sa colonne */
            line-height: 1.1;
        }

        .student-table {
            width: 100%;
            border-collapse: collapse;
        }

        .student-table td {
            padding: 0.4mm 0 !important;
            vertical-align: middle !important;
        }

        .info-key {
            font-size: 4.6pt;
            font-weight: bold;
            color: #64748b;
            text-transform: uppercase;
            width: 14mm;
        }

        .info-sep {
            font-size: 5pt;
            color: #cbd5e1;
            width: 2mm;
            text-align: center;
        }

        .info-val {
            font-size: 5pt;
            font-weight: 700;
            color: #334155;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .info-val.accent {
            color: {{ $primaryColor }};
            font-weight: 800;
        }

        /* Footer */
        .footer {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 90mm;
            height: 12mm;
            background: #ffffff;
            border-top: 1px solid #e2e8f0;
        }

        .footer-left {
            position: absolute;
            top: 2mm;
            left: 3mm;
            font-size: 4.5pt;
            color: #64748b;
            line-height: 1.3;
            width: 26mm;
        }

        .footer-left strong {
            color: #10b981;
            font-weight: bold;
        }

        .footer-center {
            position: absolute;
            top: 3.5mm;
            left: 30mm;
            width: 30mm;
            text-align: center;
        }

        .barcode {
            display: inline-block;
            height: 4.5mm;
            vertical-align: bottom;
        }

        .b {
            display: inline-block;
            width: 0.35mm;
            background: #94a3b8;
            margin-right: 0.25mm;
        }

        .footer-qr {
            position: absolute;
            top: 1mm;
            right: 3mm;
            width: 25mm;
            text-align: right;
        }

        .qr-inner {
            display: inline-block;
        }

        .qr-label-text {
            display: inline-block;
            font-size: 3.5pt;
            font-weight: bold;
            color: #94a3b8;
            line-height: 1.1;
            text-align: right;
            vertical-align: middle;
            margin-right: 2mm;
        }

        .qr-image-container {
            display: inline-block;
            vertical-align: middle;
            width: 10mm;
            height: 10mm;
            background: #ffffff;
            padding: 0.4mm;
            border: 0.8px solid #cbd5e1;
            border-radius: 2px;
        }

        .qr-image {
            width: 100%;
            height: 100%;
            display: block;
        }
    </style>
</head>
<body>

@php
    $chunks = $studentsWithQr->chunk(8);
@endphp

@foreach($chunks as $chunkIndex => $pageCards)
    <table class="grid-table">
        @foreach($pageCards->chunk(2) as $rowCards)
            <tr>
                @foreach($rowCards as $item)
                    @php
                        $student = $item['student'] ?? null;
                        $qrCodeBase64 = $item['qrCodeBase64'] ?? null;

                        $studentRegistration = $student ? $student->registrations()->where('level_id', $level->id)->first() : null;

                        $hasPhoto = false;
                        if ($student && !empty($student->photo)) {
                            $pp = storage_path('app/public/' . $student->photo);
                            if (file_exists($pp)) { $hasPhoto = true; }
                        }
                    @endphp
                    <td class="card-cell">
                        @if($student)
                        <div class="card">
                            <div class="top-stripe"></div>

                            <div class="header">
                                <div class="header-logo-box">
                                    @if($schoolLogoPath)
                                        <img src="{{ $schoolLogoPath }}" alt="Logo">
                                    @else
                                        <span class="header-logo-letter">
                                            {{ strtoupper(substr($school->name ?? 'S', 0, 1)) }}
                                        </span>
                                    @endif
                                </div>

                                <div class="header-info-box">
                                    <div class="header-school-name">
                                        {{ strtoupper($school->name ?? 'Centre de Formation') }}
                                    </div>
                                    <div class="header-school-details">
                                        {{ $school->address ?? 'Campus Principal' }} @if($school->phone) • Tél: {{ $school->phone }} @endif
                                        @if($school->email) <br> {{ $school->email }} @endif
                                    </div>
                                </div>

                                <div class="header-badge-box">
                                    <div class="header-badge">
                                        <span class="header-badge-text">Carte D'étudiant</span>
                                    </div>
                                    <div class="header-year">
                                        {{ $studentRegistration?->academicYear?->name ?? date('Y') }}
                                    </div>
                                </div>
                            </div>

                            <div class="body-container">
                                <table class="main-layout-table">
                                    <tr>
                                        <td class="photo-td">
                                            <div class="photo-frame">
                                                @if($hasPhoto)
                                                    <img src="{{ storage_path('app/public/' . $student->photo) }}" alt="Photo">
                                                @else
                                                    <div class="photo-placeholder">👤</div>
                                                @endif
                                            </div>
                                            <div class="student-id-tag">ID: {{ $student->matricule }}</div>
                                        </td>

                                        <td class="separator-td">
                                            <div class="vertical-line-sep"></div>
                                        </td>

                                        <td class="infos-td">
                                            <div class="student-name">
                                                {{ strtoupper($student->last_name) }} {{ $student->first_name }}
                                            </div>

                                            <table class="student-table">
                                                <tr>
                                                    <td class="info-key">Né(e) le</td>
                                                    <td class="info-sep">›</td>
                                                    <td class="info-val">
                                                        {{ $student->birth_date ? \Carbon\Carbon::parse($student->birth_date)->format('d/m/Y') : '-' }}
                                                        @if($student->birth_place) à {{ Str::limit($student->birth_place, 13) }} @endif
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="info-key">Sexe / Nat.</td>
                                                    <td class="info-sep">›</td>
                                                    <td class="info-val">
                                                        {{ $student->sexe ?? '-' }} / {{ $student->nationalite ?? '-' }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="info-key">Filière</td>
                                                    <td class="info-sep">›</td>
                                                    <td class="info-val accent">
                                                        {{ Str::limit($studentRegistration?->program?->name ?? '-', 30) }}
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td class="info-key">Niveau</td>
                                                    <td class="info-sep">›</td>
                                                    <td class="info-val">{{ $level->name ?? '-' }}</td>
                                                </tr>
                                                <tr>
                                                    <td class="info-key">Contact</td>
                                                    <td class="info-sep">›</td>
                                                    <td class="info-val">{{ $student->phone ?? '-' }}</td>
                                                </tr>
                                            </table>
                                        </td>
                                    </tr>
                                </table>
                            </div>

                            <div class="footer">
                                <div class="footer-left">
                                    <strong>✓ Statut Actif</strong><br>
                                    Expire : {{ now()->addYears(1)->format('d/m/Y') }}
                                </div>

                                <div class="footer-center">
                                    <div class="barcode">
                                        @foreach([3,5,2,4,4,2,5,3,4,2,5,3,4,2,3] as $h)
                                            <div class="b" style="height:{{ $h * 0.6 }}mm"></div>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="footer-qr">
                                    <div class="qr-inner">
                                        <div class="qr-label-text">PASS<br>VALIDÉ</div>
                                        <div class="qr-image-container">
                                            @if($qrCodeBase64)
                                                <img class="qr-image" src="{{ $qrCodeBase64 }}" alt="QR">
                                            @else
                                                <div style="width:100%; height:100%; background:#e2e8f0; border-radius:1px;"></div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif
                    </td>
                @endforeach

                @if(count($rowCards) == 1)
                    <td class="card-cell"></td>
                @endif
            </tr>
        @endforeach
    </table>

    @if($chunkIndex < count($chunks) - 1)
        <div class="page-break"></div>
    @endif
@endforeach

</body>
</html>
