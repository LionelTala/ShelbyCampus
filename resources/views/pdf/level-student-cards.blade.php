<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Cartes d'étudiants - {{ $level->name }}</title>
    <style>
        @page {
            size: A4;
            margin: 10mm;
        }
        body {
            font-family: DejaVu Sans, sans-serif;
            margin: 0;
            padding: 0;
        }
        .cards-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
        }
        .card {
            background: white;
            border: 1px solid #ddd;
            border-radius: 10px;
            overflow: hidden;
            height: 140px;
            position: relative;
            page-break-inside: avoid;
        }
        .top-bar {
            height: 6px;
            background: linear-gradient(90deg, #2563EB, #7C3AED);
        }
        .card-content {
            padding: 8px;
            display: flex;
            gap: 8px;
            height: calc(100% - 6px);
        }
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
            border: 1px solid #2563EB;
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
        }
        .info-section {
            flex: 1;
        }
        .school-name {
            font-size: 9px;
            font-weight: bold;
            color: #2563EB;
        }
        .student-name {
            font-size: 9px;
            font-weight: bold;
            margin: 4px 0;
            border-bottom: 0.5px solid #ddd;
            padding-bottom: 2px;
        }
        .info-row {
            font-size: 7px;
            margin-bottom: 2px;
        }
        .info-label {
            font-weight: bold;
            width: 50px;
            display: inline-block;
        }
        .qr-section {
            width: 45px;
            text-align: center;
            border-left: 0.5px dashed #ddd;
            padding-left: 5px;
        }
        .qr-code {
            width: 40px;
            height: 40px;
        }
        .qr-text {
            font-size: 5px;
            color: #999;
        }
        .validity {
            font-size: 5px;
            color: #e67e22;
            text-align: center;
            margin-top: 4px;
            border-top: 0.5px solid #eee;
            padding-top: 3px;
        }
        .page-break {
            page-break-after: always;
        }
        @media print {
            .card {
                break-inside: avoid;
            }
        }
    </style>
</head>
<body>
<div class="cards-grid">
    @foreach($studentsWithQr as $item)
        @php $student = $item['student']; @endphp
        <div class="card">
            <div class="top-bar"></div>
            <div class="card-content">
                <div class="photo-section">
                    <div class="photo-frame">
                        @if($student->photo && Storage::disk('public')->exists($student->photo))
                            <img src="{{ storage_path('app/public/' . $student->photo) }}" class="student-photo">
                        @else
                            <div style="width: 100%; height: 100%; background: linear-gradient(135deg, #2563EB, #7C3AED); display: flex; align-items: center; justify-content: center;">
                                <span style="color: white; font-size: 20px;">👨‍🎓</span>
                            </div>
                        @endif
                    </div>
                    <div class="photo-label">ÉTUDIANT</div>
                </div>
                <div class="info-section">
                    <div class="school-name">{{ $school->name ?? 'CENTRE' }}</div>
                    <div class="student-name">{{ strtoupper(substr($student->last_name, 0, 15)) }} {{ substr($student->first_name, 0, 10) }}</div>
                    <div class="info-row"><span class="info-label">Matricule :</span>{{ $student->matricule }}</div>
                    <div class="info-row"><span class="info-label">Niveau :</span>{{ $level->name }}</div>
                </div>
                <div class="qr-section">
                    <img src="{{ $item['qrCodeBase64'] }}" class="qr-code">
                    <div class="qr-text">Scan</div>
                </div>
            </div>
            <div class="validity">✓ Valable jusqu'au {{ now()->addYears(1)->format('d/m/Y') }}</div>
        </div>
    @endforeach
</div>
</body>
</html>
