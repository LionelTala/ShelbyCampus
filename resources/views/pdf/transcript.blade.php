<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Relevé de notes - {{ $result['student']?->matricule ?? 'Inconnu' }}</title>
    <style>
        @page {
            size: A4;
            margin: 15mm 15mm 50mm 15mm;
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

        /* ─── EN-TÊTE ───────────────────────────────────────────────── */
        .header {
            display: table;
            width: 100%;
            border-bottom: 3px solid {{ $school?->primary_color ?? '#1e3a8a' }};
            padding-bottom: 10px;
            margin-bottom: 14px;
        }

        .header-logo { display: table-cell; width: 80px; vertical-align: middle; }
        .header-logo img { height: 65px; }

        .header-info {
            display: table-cell;
            vertical-align: middle;
            text-align: center;
        }

        .school-name {
            font-size: 15px;
            font-weight: bold;
            color: {{ $school?->primary_color ?? '#1e3a8a' }};
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .school-sub {
            font-size: 9px;
            color: #555;
            margin-top: 2px;
        }

        /* ─── TITRE DU DOCUMENT ─────────────────────────────────────── */
        .doc-title-wrap {
            text-align: center;
            margin: 12px 0 10px;
        }

        .doc-title {
            display: inline-block;
            font-size: 16px;
            font-weight: bold;
            color: #1e3a8a;
            letter-spacing: 3px;
            padding: 6px 30px;
            border-top: 2px solid #1e3a8a;
            border-bottom: 2px solid #1e3a8a;
        }

        /* ─── INFOS ÉTUDIANT ────────────────────────────────────────── */
        .info-block {
            border: 1px solid #c5d3ec;
            border-radius: 3px;
            margin-bottom: 12px;
            overflow: hidden;
        }

        .info-block-title {
            background: #1e3a8a;
            color: white;
            font-size: 9px;
            font-weight: bold;
            letter-spacing: 1px;
            padding: 4px 10px;
            text-transform: uppercase;
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
        }

        .info-table td {
            padding: 5px 10px;
            border-bottom: 1px solid #e8eef8;
            font-size: 10px;
        }

        .info-table tr:last-child td {
            border-bottom: none;
        }

        .info-label {
            font-weight: bold;
            color: #1e3a8a;
            width: 22%;
            white-space: nowrap;
        }

        .info-value {
            width: 28%;
        }

        /* ─── TABLEAU DES NOTES ─────────────────────────────────────── */
        .section-title {
            background: #eef2fb;
            border-left: 4px solid #1e3a8a;
            padding: 5px 10px;
            font-size: 10px;
            font-weight: bold;
            color: #1e3a8a;
            margin-bottom: 0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .grades-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
            font-size: 9px;
        }

        .grades-table thead tr {
            background: #1e3a8a;
            color: white;
        }

        .grades-table th {
            padding: 7px 5px;
            text-align: center;
            font-size: 9px;
            font-weight: bold;
            letter-spacing: 0.3px;
            text-transform: uppercase;
        }

        .grades-table th.text-left { text-align: left; padding-left: 8px; }

        .grades-table tbody tr:nth-child(even) { background: #f4f7fd; }

        .grades-table td {
            border: 1px solid #dbe4f3;
            padding: 5px 4px;
            text-align: center;
        }

        .grades-table td.text-left { text-align: left; padding-left: 8px; }

        .badge-va {
            background: #dcfce7;
            color: #166534;
            border-radius: 2px;
            padding: 1px 5px;
            font-weight: bold;
            font-size: 8px;
        }

        .badge-nv {
            background: #fee2e2;
            color: #991b1b;
            border-radius: 2px;
            padding: 1px 5px;
            font-weight: bold;
            font-size: 8px;
        }

        /* ─── RÉCAPITULATIF ─────────────────────────────────────────── */
        .summary-wrap {
            display: table;
            width: 100%;
            margin-top: 8px;
            margin-bottom: 10px;
        }

        .summary-left  { display: table-cell; width: 65%; vertical-align: top; }
        .summary-right { display: table-cell; width: 35%; vertical-align: top; padding-left: 12px; }

        .summary-box {
            border: 1.5px solid #1e3a8a;
            border-radius: 3px;
            overflow: hidden;
        }

        .summary-box-title {
            background: #1e3a8a;
            color: white;
            font-size: 9px;
            font-weight: bold;
            padding: 4px 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .summary-box-body { padding: 8px 10px; }

        .summary-row {
            display: table;
            width: 100%;
            margin-bottom: 4px;
        }

        .summary-row-label {
            display: table-cell;
            color: #555;
            font-size: 9px;
            width: 55%;
        }

        .summary-row-value {
            display: table-cell;
            font-weight: bold;
            font-size: 10px;
            color: #1e3a8a;
        }

        /* ─── DÉCISION ──────────────────────────────────────────────── */
        .decision {
            padding: 7px 12px;
            font-weight: bold;
            font-size: 11px;
            text-align: center;
            border-radius: 3px;
            letter-spacing: 1px;
        }

        .decision-admitted  { background: #dcfce7; border: 1.5px solid #16a34a; color: #14532d; }
        .decision-graduated { background: #dbeafe; border: 1.5px solid #2563eb; color: #1e3a8a; }
        .decision-retaking  { background: #ffedd5; border: 1.5px solid #f97316; color: #7c2d12; }
        .decision-failed    { background: #fee2e2; border: 1.5px solid #dc2626; color: #7f1d1d; }

        /* ─── SIGNATURE + QR FIXÉS EN BAS ──────────────────────────── */
        .bottom-section {
            position: fixed;
            bottom: 60mm;
            display: table;
            width: 100%;
        }

        .bottom-qr {
            display: table-cell;
            width: 110px;
            vertical-align: bottom;
            text-align: center;
        }

        .bottom-qr img {
            width: 80px;
            height: 80px;
            display: block;
            margin: 0 auto;
        }

        .bottom-qr-label {
            font-size: 7.5px;
            color: #555;
            margin-top: 4px;
            font-style: italic;
        }

        .bottom-spacer {
            display: table-cell;
        }

        .bottom-signature {
            display: table-cell;
            width: 200px;
            vertical-align: bottom;
            text-align: center;
        }

        .signature-city {
            font-size: 10px;
            color: #333;
            margin-bottom: 45px;
        }

        .signature-line {
            border-top: 1px solid #333;
            padding-top: 6px;
        }

        .signature-name {
            font-size: 10px;
            font-weight: bold;
            color: #1e3a8a;
        }

        .signature-title {
            font-size: 9px;
            color: #555;
            margin-top: 2px;
        }

        /* ─── FOOTER FIXÉ EN TOUT BAS ───────────────────────────────── */
        .footer {
            position: fixed;
            bottom: 5mm;
            left: 15mm;
            right: 15mm;
            text-align: center;
            font-size: 7.5px;
            color: #888;
            border-top: 1px solid #ddd;
            padding-top: 5px;
        }
    </style>
</head>
<body>

@php
    $student      = $result['student'] ?? null;
    $level        = $result['level'] ?? null;
    $program      = $result['program'] ?? null;
    $school       = $school ?? \App\Models\School::first();
    $primaryColor = $school?->primary_color ?? '#1e3a8a';

    $qrCodeBase64 = null;
    if ($student) {
        $registration = $result['registration'] ?? $student->registrations()
            ->where('program_id', $program?->id)
            ->where('level_id', $level?->id)
            ->first();

        $qrUrl = generateTranscriptQRData(
            $student,
            $result['periods'] ?? [],
            $result['average'] ?? 0,
            $registration
        );

        if ($qrUrl) {
            $qrCodeBase64 = 'data:image/png;base64,' . base64_encode(\SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')->size(80)->generate($qrUrl));
        }
    }
@endphp

<div class="header">
    <div class="header-logo">
        @if($school && $school->logo && file_exists(public_path('storage/'.$school->logo)))
            <img src="{{ public_path('storage/'.$school->logo) }}" alt="Logo">
        @else
            <div style="height: 65px;"></div>
        @endif
    </div>
    <div class="header-info">
        <div class="school-name">{{ strtoupper($school?->name ?? 'INSTITUT DE FORMATION') }}</div>
        <div class="school-sub">{{ $school?->address ?? '' }}</div>
        <div class="school-sub">Tél : {{ $school?->phone ?? '' }} @if($school?->email) &bull; {{ $school->email }} @endif</div>
    </div>
    <div style="display:table-cell; width:80px;"></div>
</div>

<div class="doc-title-wrap">
    <div class="doc-title">RELEVÉ DE NOTES</div>
</div>

<div class="info-block">
    <div class="info-block-title">Informations de l'étudiant</div>
    <table class="info-table">
        <tr>
            <td class="info-label">Nom &amp; Prénoms :</td>
            <td class="info-value"><strong>{{ $student ? strtoupper($student->last_name) . ' ' . $student->first_name : '-' }}</strong></td>
            <td class="info-label">Matricule :</td>
            <td class="info-value"><strong>{{ $student?->matricule ?? '-' }}</strong></td>
        </tr>
        <tr>
            <td class="info-label">Date &amp; Lieu de nais. :</td>
            <td class="info-value">
                @if($student?->birth_date)
                    {{ is_string($student->birth_date) ? \Carbon\Carbon::parse($student->birth_date)->format('d/m/Y') : $student->birth_date->format('d/m/Y') }}
                @else
                    -
                @endif
                — {{ $student?->birth_place ?? '-' }}
            </td>
            <td class="info-label">Sexe :</td>
            <td class="info-value">{{ $student?->sexe ?? '-' }}</td>
        </tr>
        <tr>
            <td class="info-label">Spécialité :</td>
            <td class="info-value">{{ $program?->name ?? '-' }}</td>
            <td class="info-label">Niveau :</td>
            <td class="info-value">{{ $level?->name ?? '-' }}</td>
        </tr>
        <tr>
            <td class="info-label">Année académique :</td>
            <td colspan="3">{{ $result['registration']?->academicYear?->name ?? ($registration?->academicYear?->name ?? date('Y')) }}</td>
        </tr>
    </table>
</div>

<div class="section-title">Notes par matière</div>

@php
    $totalPoints  = 0;
    $totalCoeffs  = 0;
    $courseCount  = 0;
@endphp

<table class="grades-table">
    <thead>
        <tr>
            <th width="9%">Code</th>
            <th width="44%" class="text-left">Intitulé de la matière</th>
            <th width="10%">Note /20</th>
            <th width="10%">Note /5</th>
            <th width="8%">Coeff.</th>
            <th width="11%">Mention</th>
            <th width="8%">Statut</th>
        </tr>
    </thead>
    <tbody>
        @foreach($result['periods'] ?? [] as $period)
            @if(count($result['periods'] ?? []) > 1)
            <tr>
                <td colspan="7" style="background:#e8eef8; font-weight:bold; color:#1e3a8a; padding:5px 8px; font-size:9px; text-transform:uppercase; letter-spacing:0.5px;">
                    {{ $period['period_label'] ?? 'Période' }}
                </td>
            </tr>
            @endif

            @foreach($period['courses'] ?? [] as $course)
                @php
                    $note      = $course['note'] ?? 0;
                    $coeff     = $course['coefficient'] ?? 1;
                    $note5     = round($note / 4, 2);
                    $courseCount++;

                    if      ($note >= 16) { $mention = 'Très Bien';   $validated = true;  }
                    elseif  ($note >= 14) { $mention = 'Bien';        $validated = true;  }
                    elseif  ($note >= 12) { $mention = 'Assez Bien';  $validated = true;  }
                    elseif  ($note >= 10) { $mention = 'Passable';    $validated = true;  }
                    elseif  ($note >= 8)  { $mention = 'Faible';      $validated = false; }
                    else                  { $mention = 'Insuffisant'; $validated = false; }

                    $totalPoints += $note * $coeff;
                    $totalCoeffs += $coeff;
                @endphp
                <tr>
                    <td>{{ $course['code'] ?? '-' }}</td>
                    <td class="text-left">{{ $course['name'] ?? 'Matière inconnue' }}</td>
                    <td>{{ number_format($note, 2) }}</td>
                    <td>{{ number_format($note5, 2) }}</td>
                    <td>{{ $coeff }}</td>
                    <td>{{ $mention }}</td>
                    <td>
                        <span class="{{ $validated ? 'badge-va' : 'badge-nv' }}">
                            {{ $validated ? 'VA' : 'NV' }}
                        </span>
                    </td>
                </tr>
            @endforeach
        @endforeach

        @if($courseCount == 0)
            <tr>
                <td colspan="7" style="text-align:center; padding:12px; color:#888; font-style:italic;">
                    Aucune note disponible
                </td>
            </tr>
        @endif
    </tbody>
</table>

@php
    $moyenne     = $totalCoeffs > 0 ? round($totalPoints / $totalCoeffs, 2) : 0;
    $moyenne5    = round($moyenne / 4, 2);
    $creditsObt  = $result['credits_obtained'] ?? 0;
    $creditsTotal = $result['total_credits'] ?? 0;
    $creditsPct  = $creditsTotal > 0 ? round($creditsObt / $creditsTotal * 100, 1) : 0;

    if      ($moyenne >= 16) { $mentionF = 'Très Bien';   $grade = 'A';  }
    elseif  ($moyenne >= 14) { $mentionF = 'Bien';        $grade = 'B+'; }
    elseif  ($moyenne >= 12) { $mentionF = 'Assez Bien';  $grade = 'B';  }
    elseif  ($moyenne >= 10) { $mentionF = 'Passable';    $grade = 'C+'; }
    elseif  ($moyenne >= 8)  { $mentionF = 'Faible';      $grade = 'D';  }
    else                     { $mentionF = 'Insuffisant'; $grade = 'E';  }

    $decision      = $result['decision'] ?? 'failed';
    $decisionClass = match($decision) {
        'admitted'  => 'decision-admitted',
        'graduated' => 'decision-graduated',
        'retaking'  => 'decision-retaking',
        default     => 'decision-failed',
    };
    $decisionText = match($decision) {
        'admitted'  => '✓ ADMIS AU NIVEAU SUPÉRIEUR',
        'graduated' => '✓ DIPLÔMÉ(E)',
        'retaking'  => '↺ REDOUBLEMENT AUTORISÉ',
        default     => '✗ NON ADMIS(E)',
    };
@endphp

<div class="summary-wrap">
    <div class="summary-left">
        <div class="summary-box">
            <div class="summary-box-title">Récapitulatif général</div>
            <div class="summary-box-body">
                <div class="summary-row">
                    <div class="summary-row-label">Moyenne générale (/20) :</div>
                    <div class="summary-row-value">{{ $moyenne }}</div>
                </div>
                <div class="summary-row">
                    <div class="summary-row-label">Note sur 5 :</div>
                    <div class="summary-row-value">{{ $moyenne5 }}</div>
                </div>
                <div class="summary-row">
                    <div class="summary-row-label">Mention :</div>
                    <div class="summary-row-value">{{ $mentionF }}</div>
                </div>
                <div class="summary-row">
                    <div class="summary-row-label">Grade :</div>
                    <div class="summary-row-value">{{ $grade }}</div>
                </div>
                <div class="summary-row">
                    <div class="summary-row-label">Crédits obtenus :</div>
                    <div class="summary-row-value">{{ $creditsObt }} / {{ $creditsTotal }} ({{ $creditsPct }} %)</div>
                </div>
            </div>
        </div>
    </div>
    <div class="summary-right">
        <div class="decision {{ $decisionClass }}">
            {{ $decisionText }}
        </div>
    </div>
</div>

<div class="bottom-section">
    {{-- QR Code à gauche --}}
    <div class="bottom-qr">
        @if(isset($qrCodeBase64) && $qrCodeBase64)
            <img src="{{ $qrCodeBase64 }}" alt="QR Code de vérification">
            <div class="bottom-qr-label">📱 Scanner pour vérifier</div>
        @endif
    </div>

    {{-- Espace tel quel --}}
    <div class="bottom-spacer"></div>

    {{-- Signature à droite --}}
    <div class="bottom-signature">
        <div class="signature-city">
            Fait à {{ $school?->city ?? 'Douala' }}, le {{ now()->format('d/m/Y') }}
        </div>
        <div class="signature-line">
            <div class="signature-name">{{ $school?->director_name ?? 'Le Directeur' }}</div>
            <div class="signature-title">{{ $school?->director_title ?? 'Directeur Général' }}</div>
        </div>
    </div>
</div>

<div class="footer">
    <strong>{{ strtoupper($school?->name ?? 'INSTITUT DE FORMATION') }}</strong>
    @if($school?->address) &nbsp;|&nbsp; {{ $school->address }} @endif
    @if($school?->phone) &nbsp;|&nbsp; Tél : {{ $school->phone }} @endif
    @if($school?->email) &nbsp;|&nbsp; {{ $school->email }} @endif<br>
    Document officiel &mdash; généré le {{ now()->format('d/m/Y à H:i') }}
    &nbsp;&bull;&nbsp; Ce document est sécurisé et vérifiable par QR Code
</div>

</body>
</html>
