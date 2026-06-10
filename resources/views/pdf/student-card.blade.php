<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Carte d'étudiant - {{ $student->matricule }}</title>
    <style>
        @page {
            size: A4;
            margin: 8mm;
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

        /* Une seule carte centrée */
        .card-container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .card {
            width: 85mm;
            height: 54mm;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
            position: relative;
        }

        /* Bandes décoratives */
        .top-bar {
            height: 5px;
            background: linear-gradient(90deg, {{ $school->primary_color ?? '#2563EB' }}, {{ $school->secondary_color ?? '#7C3AED' }});
        }

        .bottom-bar {
            height: 3px;
            background: linear-gradient(90deg, {{ $school->primary_color ?? '#2563EB' }}, {{ $school->secondary_color ?? '#7C3AED' }});
        }

        /* Contenu principal */
        .card-content {
            padding: 8px 10px;
            display: flex;
            gap: 10px;
        }

        /* Section photo */
        .photo-section {
            width: 60px;
            text-align: center;
        }

        .photo-frame {
            width: 55px;
            height: 55px;
            background: #f5f5f5;
            border-radius: 50%;
            overflow: hidden;
            border: 2px solid {{ $school->primary_color ?? '#2563EB' }};
            margin-bottom: 4px;
        }

        .student-photo {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .photo-label {
            font-size: 6px;
            color: #666;
            font-weight: bold;
        }

        /* Section informations */
        .info-section {
            flex: 1;
        }

        .school-name {
            font-size: 10px;
            font-weight: bold;
            color: {{ $school->primary_color ?? '#2563EB' }};
            margin-bottom: 2px;
        }

        .school-sub {
            font-size: 6px;
            color: #666;
            margin-bottom: 6px;
        }

        .student-name {
            font-size: 9px;
            font-weight: bold;
            color: #333;
            margin-bottom: 5px;
            border-bottom: 0.5px solid #ddd;
            padding-bottom: 2px;
        }

        .info-row {
            margin-bottom: 3px;
            font-size: 7px;
        }

        .info-label {
            font-weight: bold;
            width: 50px;
            display: inline-block;
            color: #555;
        }

        .info-value {
            color: #333;
        }

        /* Section QR */
        .qr-section {
            width: 50px;
            text-align: center;
            border-left: 0.5px dashed #ddd;
            padding-left: 8px;
        }

        .qr-code {
            width: 45px;
            height: 45px;
            margin-bottom: 3px;
        }

        .qr-text {
            font-size: 5px;
            color: #999;
        }

        /* Footer */
        .card-footer {
            padding: 4px 10px;
            font-size: 6px;
            color: #999;
            text-align: center;
            border-top: 0.5px solid #eee;
        }

        .validity {
            color: #e67e22;
        }
    </style>
</head>
<body>

@php
    $primaryColor = $school->primary_color ?? '#2563EB';
    $secondaryColor = $school->secondary_color ?? '#7C3AED';

    $hasPhoto = false;
    if ($student->photo && !empty($student->photo)) {
        try {
            $hasPhoto = Storage::disk('public')->exists($student->photo);
        } catch (\Exception $e) {
            $hasPhoto = false;
        }
    }
@endphp

<div class="card-container">
    <div class="card">
        <div class="top-bar"></div>
        <div class="card-content">
            <!-- Photo -->
            <div class="photo-section">
                <div class="photo-frame">
                    @if($hasPhoto)
                        <img src="{{ storage_path('app/public/' . $student->photo) }}" class="student-photo" alt="Photo">
                    @else
                        <div style="width: 100%; height: 100%; background: linear-gradient(135deg, {{ $primaryColor }}, {{ $secondaryColor }}); display: flex; align-items: center; justify-content: center;">
                            <span style="color: white; font-size: 22px;">🎓</span>
                        </div>
                    @endif
                </div>
                <div class="photo-label">ÉTUDIANT</div>
            </div>

            <!-- Informations -->
            <div class="info-section">
                <div class="school-name">{{ strtoupper($school->name ?? 'CENTRE DE FORMATION') }}</div>
                <div class="school-sub">{{ $school->address ?? '' }}</div>
                <div class="student-name">{{ strtoupper($student->last_name) }} {{ $student->first_name }}</div>
                <div class="info-row">
                    <span class="info-label">Matricule :</span>
                    <span class="info-value">{{ $student->matricule }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Formation :</span>
                    <span class="info-value">{{ $registration?->program->shortcode ?? '-' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Niveau :</span>
                    <span class="info-value">{{ $registration?->level->name ?? '-' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Année :</span>
                    <span class="info-value">{{ $registration?->academicYear->name ?? date('Y') }}</span>
                </div>
            </div>

            <!-- QR Code -->
            <div class="qr-section">
                @if(isset($qrCodeBase64))
                    <img src="{{ $qrCodeBase64 }}" class="qr-code">
                    <div class="qr-text">Scan pour vérifier</div>
                @endif
            </div>
        </div>
        <div class="card-footer">
            <span class="validity">✓ Certifié</span> - Valable jusqu'au {{ now()->addYears(1)->format('d/m/Y') }}
        </div>
        <div class="bottom-bar"></div>
    </div>
</div>

</body>
</html>
