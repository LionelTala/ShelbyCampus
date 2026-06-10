<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Liste des étudiants - {{ $date->format('d/m/Y') }}</title>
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

        .page-container {
            position: relative;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .main-content {
            flex: 1;
        }

        /* ─── EN-TÊTE ───────────────────────────────────────────────── */
        .header {
            display: table;
            width: 100%;
            border-bottom: 3px solid {{ $school->primary_color ?? '#1e3a8a' }};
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
            color: {{ $school->primary_color ?? '#1e3a8a' }};
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .school-sub {
            font-size: 9px;
            color: #555;
            margin-top: 2px;
        }

        .header-right {
            display: table-cell;
            width: 80px;
            vertical-align: middle;
        }

        /* ─── TITRE ─────────────────────────────────────────────────── */
        .doc-title-wrap {
            text-align: center;
            margin: 12px 0 15px;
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

        /* ─── FILTRES ───────────────────────────────────────────────── */
        .filters-block {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 10px 12px;
            margin-bottom: 15px;
        }

        .filters-title {
            font-weight: bold;
            font-size: 9px;
            color: #1e3a8a;
            text-transform: uppercase;
            margin-bottom: 6px;
        }

        .filters-content {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            font-size: 9px;
        }

        .filter-item {
            background: white;
            padding: 4px 10px;
            border-radius: 4px;
            border: 1px solid #e2e8f0;
        }

        .filter-label {
            font-weight: bold;
            color: #475569;
        }

        .filter-value {
            color: #1e3a8a;
            font-weight: 500;
            margin-left: 5px;
        }

        /* ─── TABLEAU ───────────────────────────────────────────────── */
        .students-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
            font-size: 9px;
        }

        .students-table th {
            background: #1e3a8a;
            color: white;
            padding: 8px 6px;
            text-align: center;
            font-weight: bold;
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .students-table td {
            border: 1px solid #dbe4f3;
            padding: 6px 5px;
            text-align: left;
        }

        .students-table tbody tr:nth-child(even) {
            background: #f8fafc;
        }

        .students-table tbody tr:hover {
            background: #eef2ff;
        }

        .badge-active {
            background: #dcfce7;
            color: #166534;
            padding: 2px 6px;
            border-radius: 12px;
            font-size: 8px;
            font-weight: bold;
        }

        .badge-pending {
            background: #fef3c7;
            color: #92400e;
            padding: 2px 6px;
            border-radius: 12px;
            font-size: 8px;
            font-weight: bold;
        }

        .badge-archived {
            background: #fee2e2;
            color: #991b1b;
            padding: 2px 6px;
            border-radius: 12px;
            font-size: 8px;
            font-weight: bold;
        }

        .badge-graduated {
            background: #dbeafe;
            color: #1e40af;
            padding: 2px 6px;
            border-radius: 12px;
            font-size: 8px;
            font-weight: bold;
        }

        /* ─── RÉCAPITULATIF ─────────────────────────────────────────── */
        .summary-box {
            margin-top: 15px;
            padding: 10px 12px;
            background: #f1f5f9;
            border-radius: 8px;
            display: flex;
            justify-content: space-between;
            font-size: 9px;
        }

        /* ─── SIGNATURE ─────────────────────────────────────────────── */
        .signature-section {
            margin-top: 20px;
            text-align: right;
        }

        .signature-line {
            display: inline-block;
            width: 200px;
            border-top: 1px solid #333;
            padding-top: 6px;
            text-align: center;
        }

        .signature-name {
            font-size: 10px;
            font-weight: bold;
            color: #1e3a8a;
        }

        /* ─── FOOTER ────────────────────────────────────────────────── */
        .footer {
            margin-top: 20px;
            text-align: center;
            font-size: 7.5px;
            color: #888;
            border-top: 1px solid #ddd;
            padding-top: 8px;
        }
    </style>
</head>
<body>

@php
    $primaryColor = $school->primary_color ?? '#1e3a8a';
    $statusCounts = [
        'active' => 0,
        'pending' => 0,
        'archived' => 0,
        'graduated' => 0,
    ];
    foreach($students as $student) {
        if (isset($statusCounts[$student->status])) {
            $statusCounts[$student->status]++;
        }
    }
@endphp

<div class="page-container">
    <div class="main-content">
        <!-- ═══ EN-TÊTE ═══════════════════════════════════════════════ -->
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

        <!-- ═══ TITRE ═════════════════════════════════════════════════ -->
        <div class="doc-title-wrap">
            <div class="doc-title">📋 LISTE DES ÉTUDIANTS</div>
        </div>

        <!-- ═══ FILTRES ═══════════════════════════════════════════════ -->
        <div class="filters-block">
            <div class="filters-title">📌 Filtres appliqués</div>
            <div class="filters-content">
                <div class="filter-item">
                    <span class="filter-label">Formation :</span>
                    <span class="filter-value">{{ $filters['program'] ?? 'Toutes' }}</span>
                </div>
                <div class="filter-item">
                    <span class="filter-label">Niveau :</span>
                    <span class="filter-value">{{ $filters['level'] ?? 'Tous' }}</span>
                </div>
                <div class="filter-item">
                    <span class="filter-label">Statut :</span>
                    <span class="filter-value">{{ $filters['status'] ?? 'Tous' }}</span>
                </div>
                <div class="filter-item">
                    <span class="filter-label">Date génération :</span>
                    <span class="filter-value">{{ $date->format('d/m/Y H:i') }}</span>
                </div>
            </div>
        </div>

        <!-- ═══ TABLEAU DES ÉTUDIANTS ═══════════════════════════════════ -->
        <table class="students-table">
            <thead>
                <tr>
                    <th width="5%">#</th>
                    <th width="15%">Matricule</th>
                    <th width="20%">Nom & Prénoms</th>
                    <th width="12%">Date naiss.</th>
                    <th width="12%">Téléphone</th>
                    <th width="12%">Formation</th>
                    <th width="12%">Niveau</th>
                    <th width="12%">Statut</th>
                </tr>
            </thead>
            <tbody>
                @foreach($students as $index => $student)
                    @php
                        $currentReg = $student->registrations->first();
                    @endphp
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td><strong style="color: {{ $primaryColor }}">{{ $student->matricule }}</strong></td>
                        <td>{{ strtoupper($student->last_name) }} {{ $student->first_name }}</td>
                        <td>{{ $student->birth_date->format('d/m/Y') }}</td>
                        <td>{{ $student->phone ?? '-' }}</td>
                        <td>{{ $currentReg?->program->shortcode ?? '-' }}</td>
                        <td>{{ $currentReg?->level->name ?? '-' }}</td>
                        <td>
                            @if($student->status == 'active')
                                <span class="badge-active">✓ Actif</span>
                            @elseif($student->status == 'pending')
                                <span class="badge-pending">⏳ En attente</span>
                            @elseif($student->status == 'graduated')
                                <span class="badge-graduated">🎓 Diplômé</span>
                            @else
                                <span class="badge-archived">📁 Archivé</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- ═══ RÉCAPITULATIF ══════════════════════════════════════════ -->
        <div class="summary-box">
            <div><strong>Total étudiants :</strong> {{ count($students) }}</div>
            <div><strong>Actifs :</strong> {{ $statusCounts['active'] }}</div>
            <div><strong>En attente :</strong> {{ $statusCounts['pending'] }}</div>
            <div><strong>Diplômés :</strong> {{ $statusCounts['graduated'] }}</div>
            <div><strong>Archivés :</strong> {{ $statusCounts['archived'] }}</div>
        </div>

    </div>

    <!-- ═══ SIGNATURE ═════════════════════════════════════════════════ -->
    <div class="signature-section">
        <div class="signature-line">
            <div class="signature-name">{{ $school->director_name ?? 'Le Directeur Général' }}</div>
            <div style="font-size:7px;">Cachet et signature</div>
        </div>
    </div>

    <!-- ═══ FOOTER ════════════════════════════════════════════════════ -->
    <div class="footer">
        <strong>{{ strtoupper($school->name ?? 'INSTITUT DE FORMATION') }}</strong> |
        {{ $school->address ?? '' }} | 📞 {{ $school->phone ?? '' }} | ✉ {{ $school->email ?? '' }}<br>
        Document généré le {{ $date->format('d/m/Y à H:i') }} — Liste officielle des étudiants
    </div>
</div>
</body>
</html>
