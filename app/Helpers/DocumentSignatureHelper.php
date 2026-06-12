<?php

use Illuminate\Support\Facades\Hash;

if (!function_exists('generateDocumentSignature')) {
    /**
     * Génère une signature HMAC-SHA256 sécurisée pour un tableau de données.
     */
    function generateDocumentSignature($data)
    {
        $secretKey = env('DOCUMENT_SIGNATURE_KEY', 'ShelbyCampus_S3cr3tK3y_2026');
        $dataString = is_array($data) ? json_encode($data) : $data;
        return hash_hmac('sha256', $dataString, $secretKey);
    }
}

if (!function_exists('verifyDocumentSignature')) {
    /**
     * Vérifie si la signature fournie correspond aux données fournies.
     */
    function verifyDocumentSignature($data, $signature)
    {
        $expectedSignature = generateDocumentSignature($data);
        return hash_equals($expectedSignature, $signature);
    }
}

if (!function_exists('getVerificationUrl')) {
    /**
     * Récupère l'URL de base pour la vérification des documents.
     */
    function getVerificationUrl()
    {
        $appUrl = rtrim(env('APP_URL', 'http://localhost:8000'), '/');
        return $appUrl . '/verify-document';
    }
}

if (!function_exists('generateSecureQRData')) {
    /**
     * Fonction générique pour formater le payload final encodé en Base64 pour l'URL du QR Code.
     */
    function generateSecureQRData($documentType, $data)
    {
        $verificationUrl = getVerificationUrl();

        $payload = [
            'type' => $documentType,
            'data' => $data,
            'sig' => generateDocumentSignature($data),
            'v' => 1
        ];

        return $verificationUrl . '?q=' . urlencode(base64_encode(json_encode($payload)));
    }
}

if (!function_exists('generateRegistrationQRData')) {
    /**
     * Génère les données sécurisées pour l'attestation d'inscription.
     */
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
    /**
     * Génère les données sécurisées pour un reçu de paiement.
     */
    function generatePaymentQRData($payment, $student, $registration)
    {
        $data = [
            'matricule' => $student->matricule,
            'name' => $student->first_name . ' ' . $student->last_name,
            'payment_number' => $payment->payment_number,
            'payment_date' => $payment->payment_date->format('d/m/Y'), // Utilisation de la date fixe du paiement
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
    /**
     * Génère les données sécurisées pour un relevé de notes.
     */
    function generateTranscriptQRData($student, $grades, $average, $registration)
    {
        $data = [
            'matricule' => $student->matricule,
            'name' => $student->first_name . ' ' . $student->last_name,
            'average' => $average,
            'grades_count' => count($grades),
            'academic_year' => $registration->academicYear->name ?? '-', // Date fixe via l'année académique au lieu de now()
        ];

        return generateSecureQRData('transcript', $data);
    }
}

if (!function_exists('generateCertificateQRData')) {
    /**
     * Génère les données sécurisées pour un certificat de scolarité.
     */
    function generateCertificateQRData($student, $registration, $school)
    {
        $data = [
            'type' => 'certificate',
            'matricule' => $student->matricule,
            'name' => $student->first_name . ' ' . $student->last_name,
            'program' => $registration?->program->shortcode ?? '-',
            'program_name' => $registration?->program->name ?? '-',
            'level' => $registration?->level->name ?? '-',
            'academic_year' => $registration?->academicYear->name ?? date('Y'),
            'school' => $school->name ?? '',
            'validity' => 'Document certifiant l\'inscription de l\'étudiant',
        ];

        return generateSecureQRData('certificate', $data);
    }
}

if (!function_exists('generateStudentCardQRData')) {
    /**
     * Génère les données sécurisées pour la carte d'étudiant.
     */
    function generateStudentCardQRData($student, $registration)
    {
        $data = [
            'type' => 'student_card',
            'matricule' => $student->matricule,
            'name' => $student->first_name . ' ' . $student->last_name,
            'program' => $registration?->program->shortcode ?? '-',
            'level' => $registration?->level->name ?? '-',
            'academic_year' => $registration?->academicYear->name ?? date('Y'), // Permet de valider l'année en cours de manière fixe lors du scan
        ];

        return generateSecureQRData('student_card', $data);
    }
}
