<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Procès-verbal - {{ $level->name ?? 'Délibération' }}</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 5mm;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 6.5px;
            color: #1e293b;
            background-color: #ffffff;
        }

        .header-container {
            width: 100%;
            margin-bottom: 8px;
            border-bottom: 1.5px solid #0f172a;
            padding-bottom: 5px;
        }

        .school-name {
            font-size: 12px;
            font-weight: bold;
            color: #0f172a;
            text-transform: uppercase;
        }

        .school-info {
            font-size: 6px;
            color: #64748b;
            margin-top: 2px;
        }

        .title {
            font-size: 12px;
            font-weight: bold;
            margin: 5px 0;
            text-align: center;
            text-decoration: underline;
        }

        .info-grid {
            width: 100%;
            margin-bottom: 8px;
            font-size: 7px;
            border-bottom: 1px dashed #cbd5e1;
            padding-bottom: 3px;
        }

        /* Tableau avec scroll horizontal */
        .table-wrapper {
            overflow-x: auto;
            overflow-y: visible;
            margin-bottom: 10px;
            page-break-inside: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 5.5px;
            min-width: 800px;
        }

        th, td {
            padding: 3px 2px;
            text-align: center;
            border: 0.5px solid #94a3b8;
            vertical-align: middle;
        }

        th {
            background-color: #f1f5f9;
            font-weight: bold;
            font-size: 5px;
        }

        .grid-header {
            background-color: #e2e8f0;
            font-size: 6px;
        }

        .text-left { text-align: left; padding-left: 3px; }
        .text-center { text-align: center; }

        .success { color: #16a34a; font-weight: bold; }
        .error { color: #dc2626; font-weight: bold; }

        .num-col { width: 20px; background-color: #f8fafc; }
        .name-col { width: 80px; font-weight: 500; }
        .total-col { background-color: #f8fafc; font-weight: bold; }

        /* Réduction des largeurs des colonnes de notes */
        th, td {
            min-width: 14px;
        }

        .bottom-section {
            margin-top: 10px;
            display: table;
            width: 100%;
            page-break-inside: avoid;
        }

        .recap-box {
            display: table-cell;
            width: 50%;
            padding: 6px;
            background-color: #f8fafc;
            border: 0.5px solid #cbd5e1;
            border-radius: 4px;
            vertical-align: top;
        }

        .recap-title {
            font-weight: bold;
            font-size: 7px;
            margin-bottom: 4px;
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 2px;
        }

        .recap-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 2px;
        }

        .recap-line { font-size: 6.5px; }

        .signature-box {
            display: table-cell;
            width: 50%;
            text-align: right;
            vertical-align: top;
            padding-top: 5px;
        }

        .signature-title {
            font-weight: bold;
            font-size: 8px;
            margin-bottom: 30px;
            padding-right: 30px;
        }

        .signature-line {
            font-size: 7px;
            padding-right: 30px;
            font-style: italic;
        }

        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 5px;
            color: #94a3b8;
            border-top: 0.5px solid #e2e8f0;
            padding-top: 3px;
            background-color: white;
        }

        .logo {
            max-width: 50px;
            max-height: 40px;
        }
    </style>
</head>
<body>

@php
    $level = $level ?? null;
    $program = $program ?? null;
    $academic_year = $academic_year ?? null;
    $period = $period ?? null;
    $periodLabel = $periodLabel ?? 'Période ' . $period;
    $results = $results ?? [];
    $school = $school ?? null;
    $date = $date ?? now();

    // Filtrage et tri des étudiants
    $validResults = collect($results)->filter(function($result) {
        return isset($result['student']) && $result['student'] !== null;
    })->sortBy(function($result) {
        return ($result['student']->last_name ?? '') . ' ' . ($result['student']->first_name ?? '');
    })->values()->toArray();

    // Reconstruction des grilles et matières
    $allGrids = [];
    if (!empty($validResults)) {
        foreach ($validResults as $result) {
            if (isset($result['grids'])) {
                foreach ($result['grids'] as $grid) {
                    $gridId = $grid['id'] ?? $grid['code'] ?? '';
                    if (!$gridId) continue;

                    if (!isset($allGrids[$gridId])) {
                        $allGrids[$gridId] = [
                            'id' => $gridId,
                            'code' => $grid['code'] ?? '',
                            'name' => $grid['name'] ?? '',
                            'passing_threshold' => $grid['passing_threshold'] ?? 10,
                            'total_credits' => 0,
                            'courses' => []
                        ];
                    }

                    if (isset($grid['courses'])) {
                        foreach ($grid['courses'] as $course) {
                            $code = is_object($course) ? ($course->code ?? null) : ($course['code'] ?? null);
                            if ($code && !isset($allGrids[$gridId]['courses'][$code])) {
                                $credit = is_object($course) ? ($course->credit ?? 0) : ($course['credit'] ?? 0);
                                $allGrids[$gridId]['courses'][$code] = [
                                    'code' => $code,
                                    'name' => is_object($course) ? ($course->course_name ?? '') : ($course['course_name'] ?? ''),
                                    'credit' => $credit,
                                ];
                                $allGrids[$gridId]['total_credits'] += $credit;
                            }
                        }
                    }
                }
            }
        }
    }

    $totalStudents = count($validResults);
    $admittedCount = count(array_filter($validResults, fn($r) => ($r['decision'] ?? '') === 'admitted'));
    $graduatedCount = count(array_filter($validResults, fn($r) => ($r['decision'] ?? '') === 'graduated'));
    $retakeCount = count(array_filter($validResults, fn($r) => ($r['decision'] ?? '') === 'retake'));
    $failedCount = $totalStudents - ($admittedCount + $graduatedCount + $retakeCount);
    $successRate = $totalStudents > 0 ? round(($admittedCount + $graduatedCount) / $totalStudents * 100, 1) : 0;

    $primaryColor = $school->primary_color ?? '#2563EB';
@endphp

<!-- En-tête -->
<table style="width:100%; border:none; margin-bottom: 5px;">
    <tr style="border:none;">
        <td style="width:20%; text-align:left; border:none;">
            @if($school && $school->logo && Storage::disk('public')->exists($school->logo))
                <img src="{{ storage_path('app/public/' . $school->logo) }}" class="logo" alt="Logo">
            @endif
        </td>
        <td style="width:60%; text-align:center; border:none;">
            <div class="school-name">{{ strtoupper($school->name ?? 'CENTRE DE FORMATION') }}</div>
            <div class="school-info">
                {{ $school->address ?? '' }}<br>
                Tél: {{ $school->phone ?? '-' }} | Email: {{ $school->email ?? '-' }}
            </div>
            <div class="title">PROCÈS-VERBAL DE DÉLIBÉRATION</div>
        </td>
        <td style="width:20%; text-align:right; border:none; font-size:7px;">
            Année: {{ $academic_year->name ?? date('Y') }}<br>
            Date: {{ $date->format('d/m/Y') }}
        </td>
    </tr>
</table>

<!-- Informations -->
<div class="info-grid">
    Formation: {{ $program->name ?? '-' }} ({{ $program->shortcode ?? '-' }}) |
    Niveau: {{ $level->name ?? '-' }} |
    Période: {{ $periodLabel }}
</div>

@if(!empty($allGrids) && $totalStudents > 0)
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th rowspan="3" class="num-col">#</th>
                    <th rowspan="3" class="name-col">Noms et Prénoms</th>
                    @foreach($allGrids as $grid)
                        @php $coursesCount = count($grid['courses']); @endphp
                        <th colspan="{{ ($coursesCount * 4) + 2 }}" class="grid-header">
                            {{ $grid['code'] }}<br>{{ $grid['passing_threshold'] }}/20 | TC:{{ $grid['total_credits'] }}
                        </th>
                    @endforeach
                    <th rowspan="3" style="width: 18px;">CA/TC</th>
                    <th rowspan="3" style="width: 18px;">Moy.</th>
                    <th rowspan="3" style="width: 22px;">Déc.</th>
                </tr>

                <tr>
                    @foreach($allGrids as $grid)
                        @foreach($grid['courses'] as $course)
                            <th colspan="4">{{ $course['code'] }}</th>
                        @endforeach
                        <th rowspan="2">Moy</th>
                        <th rowspan="2">CA</th>
                    @endforeach
                </tr>

                <tr>
                    @foreach($allGrids as $grid)
                        @foreach($grid['courses'] as $course)
                            <th>C</th>
                            <th>E</th>
                            <th>N</th>
                            <th>Cr</th>
                        @endforeach
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach($validResults as $idx => $result)
                    @php
                        $student = $result['student'];

                        $studentData = [];
                        if (isset($result['grids'])) {
                            foreach ($result['grids'] as $g) {
                                $gId = $g['id'] ?? $g['code'] ?? '';
                                $studentData[$gId] = [
                                    'average' => $g['average'] ?? '-',
                                    'credits_obtained' => $g['credits_obtained'] ?? 0,
                                    'courses' => []
                                ];
                                if (isset($g['courses'])) {
                                    foreach ($g['courses'] as $c) {
                                        $cCode = is_object($c) ? ($c->code ?? null) : ($c['code'] ?? null);
                                        if ($cCode) {
                                            $studentData[$gId]['courses'][$cCode] = [
                                                'cc' => is_object($c) ? ($c->cc_note ?? '-') : ($c['cc_note'] ?? '-'),
                                                'exam' => is_object($c) ? ($c->exam_note ?? '-') : ($c['exam_note'] ?? '-'),
                                                'final' => is_object($c) ? ($c->final_note ?? '-') : ($c['final_note'] ?? '-'),
                                                'credit' => is_object($c) ? ($c->credit ?? 0) : ($c['credit'] ?? 0),
                                            ];
                                        }
                                    }
                                }
                            }
                        }
                    @endphp
                    <tr>
                        <td class="text-center">{{ $idx + 1 }}</td>
                        <td class="text-left">{{ strtoupper(substr($student->last_name, 0, 12)) }} {{ substr($student->first_name, 0, 8) }}</td>

                        @foreach($allGrids as $grid)
                            @php
                                $gridData = $studentData[$grid['id']] ?? ['average' => '-', 'credits_obtained' => 0, 'courses' => []];
                                $ca = $gridData['credits_obtained'];
                                $tc = $grid['total_credits'];
                            @endphp

                            @foreach($grid['courses'] as $course)
                                @php $grade = $gridData['courses'][$course['code']] ?? ['cc' => '-', 'exam' => '-', 'final' => '-', 'credit' => 0]; @endphp
                                <td>{{ is_numeric($grade['cc']) ? round($grade['cc']) : $grade['cc'] }}</td>
                                <td>{{ is_numeric($grade['exam']) ? round($grade['exam']) : $grade['exam'] }}</td>
                                <td class="total-col"><strong>{{ is_numeric($grade['final']) ? round($grade['final'], 1) : $grade['final'] }}</strong></td>
                                <td>{{ $grade['credit'] }}</td>
                            @endforeach

                            <td><strong>{{ is_numeric($gridData['average']) ? round($gridData['average'], 1) : $gridData['average'] }}</strong></td>
                            <td>{{ $ca }}/{{ $tc }}</td>
                        @endforeach

                        <td>{{ $result['total_credits_obtained'] }}/{{ $result['total_credits'] }}</td>
                        <td><strong>{{ is_numeric($result['average']) ? round($result['average'], 1) : ($result['average'] ?? '-') }}</strong></td>
                        <td>
                            @if(($result['decision'] ?? '') === 'admitted')
                                <span class="success">A</span>
                            @elseif(($result['decision'] ?? '') === 'graduated')
                                <span class="success">D</span>
                            @elseif(($result['decision'] ?? '') === 'retake')
                                <span class="error">R</span>
                            @else
                                <span class="error">E</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Récapitulatif -->
    <div class="bottom-section">
        <div class="recap-box">
            <div class="recap-title">RÉCAPITULATIF</div>
            <div class="recap-grid">
                <div class="recap-line">📊 Total: <strong>{{ $totalStudents }}</strong></div>
                <div class="recap-line">✅ Admis: {{ $admittedCount }}</div>
                <div class="recap-line">🎓 Diplômés: {{ $graduatedCount }}</div>
                <div class="recap-line">🔄 Redouble: {{ $retakeCount }}</div>
                <div class="recap-line">❌ Échec: {{ $failedCount }}</div>
                <div class="recap-line">📈 Taux: {{ $successRate }}%</div>
            </div>
        </div>

        <div class="signature-box">
            <div class="signature-title">Le Directeur</div>
            <div class="signature-line">(Signature)</div>
        </div>
    </div>
@else
    <div style="text-align:center; padding:20px; color:#dc2626;">
        ⚠️ Aucune donnée disponible
    </div>
@endif

<div class="footer">
    {{ $school->footer_text ?? 'ShelbyCampus' }} — {{ $date->format('d/m/Y H:i') }}
</div>

</body>
</html>
