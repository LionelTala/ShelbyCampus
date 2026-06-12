<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>État de Scolarité Financier</title>
    <style>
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

        .page-break {
            page-break-after: always;
        }

        .page-break:last-child {
            page-break-after: avoid;
        }

        /* ─── EN-TÊTE SANS BORDURE SUR LE LOGO ──────────────────────── */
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
            /* Bordure supprimée selon tes exigences */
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

        /* ─── TITRE DU DOCUMENT ────────────────────────────────────── */
        .doc-title {
            text-align: center;
            margin: 20px 0;
            width: 100%;
        }

        .doc-title h1 {
            display: inline-block;
            font-size: 18px;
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

        /* ─── TITRE DE LA FORMATION / FILIÈRE ──────────────────────── */
        .program-header {
            font-size: 15px;
            font-weight: bold;
            color: {{ $school->primary_color ?? '#2563EB' }};
            margin-top: 25px;
            margin-bottom: 10px;
            text-transform: uppercase;
            border-bottom: 2px solid {{ $school->secondary_color ?? '#7C3AED' }};
            padding-bottom: 4px;
            width: 98%;
        }

        /* ─── TABLEAU FINANCIER STRUCTURE STRICTE ──────────────────── */
        .financial-table {
            width: 98%;
            border-collapse: collapse;
            table-layout: fixed;
            margin-bottom: 15px;
        }

        .financial-table th {
            background-color: {{ $school->primary_color ?? '#2563EB' }};
            color: white;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 10px;
            padding: 8px 6px;
            text-align: left;
        }

        .financial-table td {
            padding: 8px 6px;
            font-size: 11px;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: middle;
        }

        .financial-table tr:nth-child(even) td {
            background-color: #f8fafc;
        }

        /* Largeurs de colonnes */
        .col-mat { width: 15%; font-weight: bold; }
        .col-name { width: 35%; text-transform: uppercase; }
        .col-level { width: 12%; text-align: center; }
        .col-money { width: 13%; text-align: right; }
        .col-status { width: 12%; text-align: center; font-weight: bold; }

        .txt-center { text-align: center; }
        .txt-right { text-align: right; }

        /* Badges de solvabilité */
        .status-paid { color: #16a34a; }
        .status-partial { color: #ea580c; }
        .status-debtor { color: #dc2626; }

        /* ─── BLOC RÉCAPITULATIF PAR FORMATION ─────────────────────── */
        .recap-box {
            width: 98%;
            background: #f8fafc;
            border-top: 2px solid #cbd5e1;
            border-bottom: 2px solid #cbd5e1;
            padding: 8px 12px;
            margin-bottom: 30px;
        }

        .recap-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
        }

        .recap-table td {
            padding: 3px 0;
        }

        /* ─── GRAND RÉSUMÉ FINAL COMPLET ───────────────────────────── */
        .grand-summary {
            width: 98%;
            margin-top: 35px;
            background: #f1f5f9;
            border: 2px solid {{ $school->primary_color ?? '#2563EB' }};
            border-left: 8px solid {{ $school->primary_color ?? '#2563EB' }};
            padding: 15px;
        }

        .grand-summary h2 {
            font-size: 14px;
            font-weight: bold;
            color: #0f172a;
            margin-bottom: 10px;
            text-transform: uppercase;
            border-bottom: 1px solid #cbd5e1;
            padding-bottom: 5px;
        }

        .summary-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }

        .summary-table td {
            padding: 4px 0;
        }

        .summary-label {
            font-weight: bold;
            color: #475569;
            width: 40%;
        }

        .summary-value {
            text-align: right;
            font-weight: bold;
            font-size: 13px;
            color: #000000;
        }

        /* ─── BAS DE PAGE ──────────────────────────────────────────── */
        .footer-info {
            margin-top: 25px;
            width: 98%;
            font-size: 9px;
            color: #94a3b8;
            border-top: 1px solid #e2e8f0;
            padding-top: 8px;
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
        <h1>ÉTAT DE SCOLARITÉ COMPLET (FINANCIER)</h1>
        <div style="text-align: center; font-size: 11px; margin-top: 5px; font-weight: bold; color: #475569;">
            Année Académique : {{ $academicYear->name }}
        </div>
    </div>

    {{-- Boucle sur les formations collectées --}}
    @foreach($reportData as $report)
        <div class="{{ !$isSingleProgram ? 'page-break' : '' }}">

            <div class="program-header">
                {{ $report['program_name'] }}
            </div>

            <table class="financial-table">
                <thead>
                    <tr>
                        <th class="col-mat">Matricule</th>
                        <th class="col-name">Nom & Prénom(s)</th>
                        <th class="col-level class="txt-center">Niveau</th>
                        <th class="col-money class="txt-right">Versé (FCFA)</th>
                        <th class="col-money class="txt-right">Reste (FCFA)</th>
                        <th class="col-money class="txt-right">Attendu (FCFA)</th>
                        <th class="col-status class="txt-center">Situation</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($report['students'] as $student)
                        <tr>
                            <td class="col-mat">{{ $student['matricule'] }}</td>
                            <td class="col-name">{{ $student['name'] }}</td>
                            <td class="col-level txt-center">{{ $student['level'] }}</td>
                            <td class="col-money txt-right">{{ number_format($student['amount_paid'], 0, ',', ' ') }}</td>
                            <td class="col-money txt-right">{{ number_format($student['remaining_amount'], 0, ',', ' ') }}</td>
                            <td class="col-money txt-right">{{ number_format($student['total_expected'], 0, ',', ' ') }}</td>
                            <td class="col-status txt-center">
                                @if($student['solvability'] === 'Déjà payé')
                                    <span class="status-paid">Déjà payé</span>
                                @elseif($student['solvability'] === 'Partiel')
                                    <span class="status-partial">Partiel</span>
                                @else
                                    <span class="status-debtor">Insolvable</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 15px; color: #64748b;">
                                Aucun effectif enregistré pour cette formation.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="recap-box">
                <table class="recap-table">
                    <tr>
                        <td style="width: 33%;">Montant Total perçu : <strong style="color: #16a34a; font-size: 12px;">{{ number_format($report['total_paid'], 0, ',', ' ') }} FCFA</strong></td>
                        <td style="width: 33%; text-align: center;">Montant Total restant : <strong style="color: #dc2626; font-size: 12px;">{{ number_format($report['total_remaining'], 0, ',', ' ') }} FCFA</strong></td>
                        <td style="width: 34%; text-align: right;">Montant Total attendu : <strong style="font-size: 12px;">{{ number_format($report['total_expected'], 0, ',', ' ') }} FCFA</strong></td>
                    </tr>
                </table>
            </div>

        </div>
    @endforeach

    {{-- Grand résumé final (Visible tout le temps, mais particulièrement crucial pour l'export global multi-formations) --}}
    <div class="grand-summary">
        <h2>Résumé global financier de l'extraction</h2>
        <table class="summary-table">
            <tr>
                <td class="summary-label">Montant global perçu (Toutes formations confondues) :</td>
                <td class="summary-value" style="color: #16a34a;">{{ number_format($grandTotalPaid, 0, ',', ' ') }} FCFA</td>
            </tr>
            <tr>
                <td class="summary-label">Montant global restant en caisse :</td>
                <td class="summary-value" style="color: #dc2626;">{{ number_format($grandTotalRemaining, 0, ',', ' ') }} FCFA</td>
            </tr>
            <tr style="border-top: 1px dashed #cbd5e1;">
                <td class="summary-label" style="padding-top: 6px;">Budget total attendu sur l'extraction :</td>
                <td class="summary-value" style="padding-top: 6px; font-size: 14px;">{{ number_format($grandTotalExpected, 0, ',', ' ') }} FCFA</td>
            </tr>
        </table>
    </div>

    <div class="footer-info text-center" style="margin-top: 40px; text-align: center;">
        Document financier extrait le {{ $date->format('d/m/Y à H:i') }} — Shelby Management System — Confidentiel
    </div>

</div>

</body>
</html>
