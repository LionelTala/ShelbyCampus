<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Liste des Étudiants</title>
    <style>
        /* 1. Définition des marges physiques de la page */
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
            line-height: 1.5;
            width: 100%;
        }

        .container {
            width: 96%;
            margin-left: 10px;
            position: relative;
        }

        /* ─── EN-TÊTE PARFAITEMENT ALIGNÉ ───────────────────────────── */
        .header {
            margin-bottom: 25px;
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
            font-size: 22px;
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

        /* ─── TITRE DE LA LISTE EFFECTIF ───────────────────────────── */
        .doc-title {
            text-align: center;
            margin: 20px 0;
            width: 100%;
        }

        .doc-title h1 {
            display: inline-block;
            font-size: 20px;
            font-weight: bold;
            color: #0f172a;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin: 0;
            padding: 6px 30px;
            border-top: 3px solid {{ $school->secondary_color ?? '#7C3AED' }};
            border-bottom: 3px solid {{ $school->secondary_color ?? '#7C3AED' }};
            background: white;
        }

        /* ─── BLOC DES FILTRES ACTIFS ──────────────────────────────── */
        .filters-box {
            width: 98%;
            margin-bottom: 20px;
            background: #f8fafc;
            border-left: 4px solid {{ $school->secondary_color ?? '#7C3AED' }};
            padding: 10px 15px;
            font-size: 12px;
        }

        .filters-table {
            width: 100%;
            border-collapse: collapse;
        }

        .filters-table td {
            padding: 2px 0;
        }

        .filter-label {
            font-weight: bold;
            color: #475569;
            width: 15%;
        }

        .filter-value {
            color: #000000;
            font-weight: bold;
        }

        /* ─── TABLEAU DES ÉTUDIANTS NETTOYÉ ───────────────────────── */
        .student-table {
            width: 98%;
            border-collapse: collapse;
            margin-top: 15px;
            table-layout: fixed;
        }

        .student-table th {
            background-color: {{ $school->primary_color ?? '#2563EB' }};
            color: white;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 11px;
            padding: 10px 8px;
            text-align: left;
            border: 1px solid {{ $school->primary_color ?? '#2563EB' }};
        }

        .student-table td {
            padding: 9px 8px;
            font-size: 12px;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: middle;
            color: #0f172a;
        }

        /* Alternance des lignes pour une meilleure lecture */
        .student-table tr:nth-child(even) td {
            background-color: #f8fafc;
        }

        /* Tailles strictes des colonnes pour éviter les débordements */
        .col-num { width: 6%; text-align: center; font-weight: bold; color: #64748b; }
        .col-mat { width: 18%; font-weight: bold; }
        .col-name { width: 46%; text-transform: uppercase; }
        .col-sexe { width: 10%; text-align: center; }
        .col-date { width: 20%; text-align: right; }

        .student-table th.col-num, .student-table th.col-sexe { text-align: center; }
        .student-table th.col-date { text-align: right; }

        /* ─── PIED DE PAGE ET EMPREINTE DE DATE ────────────────────── */
        .footer-info {
            margin-top: 30px;
            width: 98%;
            font-size: 10px;
            color: #94a3b8;
            border-top: 1px solid #e2e8f0;
            padding-top: 10px;
        }

        .footer-table {
            width: 100%;
            border-collapse: collapse;
        }

        .footer-left {
            text-align: left;
        }

        .footer-right {
            text-align: right;
            font-style: italic;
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

<div class="container">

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
        <h1>LISTE DES ÉTUDIANTS</h1>
    </div>

    <div class="filters-box">
        <table class="filters-table">
            <tr>
                <td class="filter-label">Filière :</td>
                <td class="filter-value">{{ $filters['program'] }}</td>
                <td class="filter-label" style="text-align: right; padding-right: 15px;">Niveau :</td>
                <td class="filter-value">{{ $filters['level'] }}</td>
            </tr>
        </table>
    </div>

    <table class="student-table">
        <thead>
            <tr>
                <th class="col-num">N°</th>
                <th class="col-mat">Matricule</th>
                <th class="col-name">Nom & Prénom(s)</th>
                <th class="col-sexe">Sexe</th>
                <th class="col-date">Date de Naiss.</th>
            </tr>
        </thead>
        <tbody>
            @forelse($students as $index => $student)
                <tr>
                    <td class="col-num">{{ $index + 1 }}</td>
                    <td class="col-mat">{{ $student->matricule }}</td>
                    <td class="col-name">{{ strtoupper($student->last_name) }} {{ $student->first_name }}</td>
                    <td class="col-sexe">{{ $student->sexe ?? '-' }}</td>
                    <td class="col-date">{{ $student->birth_date ? \Carbon\Carbon::parse($student->birth_date)->format('d/m/Y') : '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center; padding: 20px; color: #64748b;">
                        Aucun étudiant trouvé pour cette sélection.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer-info">
        <table class="footer-table">
            <tr>
                <td class="footer-left">
                    Total : <strong>{{ $students->count() }}</strong> étudiant(e)s inscrit(e)s
                </td>
                <td class="footer-right">
                    Imprimé le {{ \Carbon\Carbon::parse($date)->format('d/m/Y à H:i') }}
                </td>
            </tr>
        </table>
    </div>

</div>

</body>
</html>
