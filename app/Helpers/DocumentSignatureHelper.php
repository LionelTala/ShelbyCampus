<?php

use Illuminate\Support\Facades\Hash;

if (!function_exists('generateDocumentSignature')) {
    function generateDocumentSignature($data)
    {
        $secretKey = env('DOCUMENT_SIGNATURE_KEY', 'ShelbyCampus_S3cr3tK3y_2026');
        $dataString = is_array($data) ? json_encode($data) : $data;
        return hash_hmac('sha256', $dataString, $secretKey);
    }
}

if (!function_exists('verifyDocumentSignature')) {
    function verifyDocumentSignature($data, $signature)
    {
        $expectedSignature = generateDocumentSignature($data);
        return hash_equals($expectedSignature, $signature);
    }
}

if (!function_exists('getVerificationUrl')) {
    function getVerificationUrl()
    {
        $appUrl = rtrim(env('APP_URL', 'http://localhost:8000'), '/');
        return $appUrl . '/verify-document';
    }
}

// Fonction générique pour tous les types de documents
if (!function_exists('generateSecureQRData')) {
    function generateSecureQRData($documentType, $data)
    {
        $verificationUrl = getVerificationUrl();

        $payload = [
            'type' => $documentType, // 'registration', 'payment', 'transcript', 'certificate', 'pv'
            'data' => $data,
            'sig' => generateDocumentSignature($data),
            'v' => 1,
            'issued_at' => now()->toIso8601String()
        ];

        return $verificationUrl . '?q=' . urlencode(base64_encode(json_encode($payload)));
    }
}

// Fonctions spécifiques pour chaque type de document
if (!function_exists('generateRegistrationQRData')) {
    function generateRegistrationQRData($student, $registration, $program, $level)
    {
        $data = [
            'matricule' => $student->matricule,
            'name' => $student->first_name . ' ' . $student->last_name,
            'program' => $program->name,
            'program_code' => $program->shortcode,
            'level' => $level->name,
            'level_rank' => $level->rank,
            'registration_number' => $registration->registration_number,
            'registration_date' => $registration->registration_date->format('d/m/Y'),
            'academic_year' => $registration->academicYear->name ?? '-',
            'status' => $registration->status,
        ];

        return generateSecureQRData('registration', $data);
    }
}

if (!function_exists('generatePaymentQRData')) {
    function generatePaymentQRData($payment, $student, $registration)
    {
        $data = [
            'matricule' => $student->matricule,
            'name' => $student->first_name . ' ' . $student->last_name,
            'payment_number' => $payment->payment_number,
            'payment_date' => $payment->payment_date->format('d/m/Y'),
            'amount' => $payment->amount,
            'remaining' => $registration->remaining_amount,
            'payment_type' => $payment->payment_type,
            'recorded_by' => $payment->recorder->name ?? '-',
            'program' => $registration->program->name ?? '-',
            'level' => $registration->level->name ?? '-',
        ];

        return generateSecureQRData('payment', $data);
    }
}

if (!function_exists('generateTranscriptQRData')) {
    function generateTranscriptQRData($student, $grades, $average)
    {
        $data = [
            'matricule' => $student->matricule,
            'name' => $student->first_name . ' ' . $student->last_name,
            'average' => $average,
            'grades_count' => count($grades),
            'issued_at' => now()->format('d/m/Y'),
        ];

        return generateSecureQRData('transcript', $data);
    }
}
if (!function_exists('generateCertificateQRData')) {
    function generateCertificateQRData($student, $registration, $school)
    {
        $verificationUrl = getVerificationUrl();

        $data = [
            'type' => 'certificate',
            'matricule' => $student->matricule,
            'name' => $student->first_name . ' ' . $student->last_name,
            'program' => $registration?->program->shortcode ?? '-',
            'program_name' => $registration?->program->name ?? '-',
            'level' => $registration?->level->name ?? '-',
            'academic_year' => $registration?->academicYear->name ?? date('Y'),
            'school' => $school->name ?? '',
            'issued_at' => now()->format('d/m/Y'),
            'validity' => 'Document certifiant l\'inscription régulière de l\'étudiant',
        ];

        $payload = [
            'data' => $data,
            'sig' => generateDocumentSignature($data),
            'v' => 1
        ];

        return $verificationUrl . '?q=' . urlencode(base64_encode(json_encode($payload)));
    }
}

// ... existing code ...

if (!function_exists('generateStudentCardQRData')) {
    function generateStudentCardQRData($student, $registration)
    {
        $verificationUrl = getVerificationUrl();

        $data = [
            'type' => 'student_card',
            'matricule' => $student->matricule,
            'name' => $student->first_name . ' ' . $student->last_name,
            'program' => $registration?->program->shortcode ?? '-',
            'level' => $registration?->level->name ?? '-',
            'valid_until' => now()->addYears(1)->format('Y-m-d'),
        ];

        $payload = [
            'data' => $data,
            'sig' => generateDocumentSignature($data),
            'v' => 1
        ];

        return $verificationUrl . '?q=' . urlencode(base64_encode(json_encode($payload)));
    }
}
if (!function_exists('generateCertificateQRData')) {
    function generateCertificateQRData($student, $registration, $school)
    {
        $verificationUrl = getVerificationUrl();

        $data = [
            'type' => 'certificate',
            'matricule' => $student->matricule,
            'name' => $student->first_name . ' ' . $student->last_name,
            'program' => $registration?->program->shortcode ?? '-',
            'level' => $registration?->level->name ?? '-',
            'school' => $school->name ?? '',
            'issued_at' => now()->format('d/m/Y'),
        ];

        $payload = [
            'data' => $data,
            'sig' => generateDocumentSignature($data),
            'v' => 1
        ];

        return $verificationUrl . '?q=' . urlencode(base64_encode(json_encode($payload)));
    }
}
