<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Emploi du temps - {{ $level->name }}</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 12mm;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DejaVu Sans', 'Arial', sans-serif;
            font-size: 9px;
            line-height: 1.3;
            color: #1a1a2e;
            background: white;
        }

        .page-container {
            width: 100%;
        }

        /* ─── EN-TÊTE ───────────────────────────────────────────────── */
        .header {
            display: table;
            width: 100%;
            border-bottom: 2px solid {{ $school->primary_color ?? '#1e3a8a' }};
            padding-bottom: 8px;
            margin-bottom: 12px;
        }

        .header-logo { display: table-cell; width: 70px; vertical-align: middle; }
        .header-logo img { height: 55px; }

        .header-info {
            display: table-cell;
            vertical-align: middle;
            text-align: center;
        }

        .school-name {
            font-size: 14px;
            font-weight: bold;
            color: {{ $school->primary_color ?? '#1e3a8a' }};
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .school-sub {
            font-size: 8px;
            color: #555;
            margin-top: 2px;
        }

        .header-right {
            display: table-cell;
            width: 70px;
        }

        /* ─── TITRE ─────────────────────────────────────────────────── */
        .doc-title-wrap {
            text-align: center;
            margin: 8px 0;
        }

        .doc-title {
            display: inline-block;
            font-size: 14px;
            font-weight: bold;
            color: #1e3a8a;
            letter-spacing: 2px;
            padding: 4px 20px;
            border-top: 2px solid #1e3a8a;
            border-bottom: 2px solid #1e3a8a;
        }

        /* ─── INFOS ─────────────────────────────────────────────────── */
        .info-block {
            border: 1px solid #c5d3ec;
            border-radius: 3px;
            margin-bottom: 10px;
            overflow: hidden;
        }

        .info-block-title {
            background: #1e3a8a;
            color: white;
            font-size: 8px;
            font-weight: bold;
            padding: 4px 8px;
            text-transform: uppercase;
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
        }

        .info-table td {
            padding: 4px 8px;
            border-bottom: 1px solid #e8eef8;
            font-size: 9px;
        }

        .info-table tr:last-child td {
            border-bottom: none;
        }

        .info-label {
            font-weight: bold;
            color: #1e3a8a;
            width: 15%;
        }

        /* ─── TABLEAU EMPLOI DU TEMPS ───────────────────────────────── */
        .schedule-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
            font-size: 8px;
        }

        .schedule-table th {
            background: #1e3a8a;
            color: white;
            padding: 5px 4px;
            text-align: center;
            font-weight: bold;
        }

        .schedule-table td {
            border: 1px solid #dbe4f3;
            padding: 5px 4px;
            vertical-align: middle;
        }

        .day-cell {
            background: #f0f4fc;
            font-weight: bold;
            text-align: center;
            width: 70px;
        }

        .course-info {
            padding: 2px;
        }

        .course-name {
            font-weight: bold;
            font-size: 8px;
            color: #1e3a8a;
            margin-bottom: 2px;
        }

        .course-detail {
            font-size: 7px;
            color: #666;
        }

        .empty-cell {
            text-align: center;
            color: #bbb;
            font-style: italic;
            padding: 8px 2px;
        }

        /* ─── LÉGENDE ───────────────────────────────────────────────── */
        .legend {
            margin-top: 10px;
            padding: 6px 8px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 3px;
        }

        .legend-title {
            font-weight: bold;
            font-size: 7px;
            color: #1e3a8a;
            margin-bottom: 3px;
            text-transform: uppercase;
        }

        .legend-items {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .legend-item {
            display: flex;
            align-items: center;
            gap: 4px;
            font-size: 7px;
        }

        .legend-color {
            width: 10px;
            height: 10px;
            border-radius: 2px;
        }

        /* ─── SIGNATURE ─────────────────────────────────────────────── */
        .signature-section {
            margin-top: 15px;
            text-align: right;
        }

        .signature-line {
            display: inline-block;
            width: 180px;
            border-top: 1px solid #333;
            padding-top: 4px;
            text-align: center;
        }

        .signature-name {
            font-size: 9px;
            font-weight: bold;
            color: #1e3a8a;
        }

        /* ─── FOOTER ────────────────────────────────────────────────── */
        .footer {
            margin-top: 15px;
            text-align: center;
            font-size: 7px;
            color: #888;
            border-top: 1px solid #ddd;
            padding-top: 5px;
        }
    </style>
</head>
<body>

@php
    $primaryColor = $school->primary_color ?? '#1e3a8a';

    $periodLabel = match($period) {
        1 => 'Semestre 1', 2 => 'Semestre 2', 3 => 'Trimestre 1',
        4 => 'Trimestre 2', 5 => 'Trimestre 3', default => 'Annuel',
    };

    // Valeurs par défaut pour startDate et endDate si non définies
    $startDate = $startDate ?? now()->startOfMonth();
    $endDate = $endDate ?? now()->endOfMonth();
@endphp

<div class="page-container">
    <!-- ═══ EN-TÊTE ═══════════════════════════════════════════════════ -->
    <div class="header">
        <div class="header-logo">
            @if($school->logo)
                <img src="{{ public_path('storage/'.$school->logo) }}" alt="Logo">
            @endif
        </div>
        <div class="header-info">
            <div class="school-name">{{ strtoupper($school->name ?? 'INSTITUT DE FORMATION') }}</div>
            <div class="school-sub">{{ $school->address ?? '' }}</div>
            <div class="school-sub">📞 {{ $school->phone ?? '' }} &bull; ✉ {{ $school->email ?? '' }}</div>
        </div>
        <div class="header-right"></div>
    </div>

    <!-- ═══ TITRE ═════════════════════════════════════════════════════ -->
    <div class="doc-title-wrap">
        <div class="doc-title">📅 EMPLOI DU TEMPS</div>
    </div>

    <!-- ═══ INFORMATIONS ═══════════════════════════════════════════════ -->
    <div class="info-block">
        <div class="info-block-title">INFORMATIONS GÉNÉRALES</div>
        <table class="info-table">
            <tr>
                <td class="info-label">Formation :</td>
                <td colspan="3"><strong>{{ $program->name ?? '-' }}</strong> ({{ $program->shortcode ?? '-' }})</td>
                <td class="info-label">Niveau :</td>
                <td><strong>{{ $level->name ?? '-' }}</strong></td>
            </tr>
            <tr>
                <td class="info-label">Année académique :</td>
                <td><strong>{{ $academic_year->name ?? date('Y') }}</strong></td>
                <td class="info-label">Période :</td>
                <td><strong>{{ $periodLabel }}</strong></td>
                <td class="info-label">Validité :</td>
                <td><strong>du {{ $startDate instanceof \DateTime ? $startDate->format('d/m/Y') : \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} au {{ $endDate instanceof \DateTime ? $endDate->format('d/m/Y') : \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}</strong></td>
            </tr>
        </table>
    </div>

    <!-- ═══ TABLEAU EMPLOI DU TEMPS (JOURS EN LIGNE, HORAIRES EN COLONNE) ═════ -->
    <table class="schedule-table">
        <thead>
            <tr>
                <th width="12%">JOUR / HORAIRE</th>
                @foreach($timeSlots as $slot)
                    <th width="{{ 88 / count($timeSlots) }}%">{{ $slot['start'] }} - {{ $slot['end'] }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach($days as $dayKey => $dayLabel)
                <tr>
                    <td class="day-cell"><strong>{{ $dayLabel }}</strong></td>
                    @foreach($timeSlots as $slotIndex => $slot)
                        @php
                            $cell = $scheduleGrid[$dayKey][$slotIndex] ?? null;
                        @endphp
                        <td>
                            @if($cell && $cell['exists'])
                                <div class="course-info" style="border-left: 2px solid {{ $cell['color'] ?? $primaryColor }}; padding-left: 4px;">
                                    <div class="course-name">{{ $cell['course_code'] ?? '' }}<br>{{ $cell['course_name'] ?? '' }}</div>
                                    @if($cell['teacher_name'])
                                        <div class="course-detail">👨‍🏫 {{ $cell['teacher_name'] }}</div>
                                    @endif
                                    @if($cell['room'])
                                        <div class="course-detail">🏛️ {{ $cell['room'] }}</div>
                                    @endif
                                </div>
                            @else
                                <div class="empty-cell">—</div>
                            @endif
                        </td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- ═══ LÉGENDE ════════════════════════════════════════════════════ -->
    @php
        $usedColors = [];
        foreach($scheduleGrid as $day => $slots) {
            foreach($slots as $slot) {
                if($slot['exists'] && $slot['color'] && !in_array($slot['color'], $usedColors)) {
                    $usedColors[] = $slot['color'];
                }
            }
        }
    @endphp

    @if(count($usedColors) > 0)
    <div class="legend">
        <div class="legend-title">🎨 LÉGENDE DES COULEURS</div>
        <div class="legend-items">
            @foreach($usedColors as $color)
            <div class="legend-item">
                <div class="legend-color" style="background-color: {{ $color }};"></div>
                <span>Matière associée</span>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- ═══ SIGNATURE ══════════════════════════════════════════════════ -->
    <div class="signature-section">
        <div class="signature-line">
            <div class="signature-name">{{ $school->director_name ?? 'Le Directeur' }}</div>
            <div style="font-size:7px;">Cachet et signature</div>
        </div>
    </div>

    <!-- ═══ FOOTER ═════════════════════════════════════════════════════ -->
    <div class="footer">
        <strong>{{ strtoupper($school->name ?? 'INSTITUT DE FORMATION') }}</strong> |
        {{ $school->address ?? '' }} | 📞 {{ $school->phone ?? '' }} | ✉ {{ $school->email ?? '' }}<br>
        Document généré le {{ $date->format('d/m/Y à H:i') }} — Emploi du temps valable du {{ $startDate instanceof \DateTime ? $startDate->format('d/m/Y') : \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} au {{ $endDate instanceof \DateTime ? $endDate->format('d/m/Y') : \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}
    </div>
</div>
</body>
</html>
