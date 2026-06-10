<?php

namespace App\Traits;

use App\Models\Notification;

trait Notifiable
{
    public function logNotification($type, $action, $title, $message, $data = [], $badgeColor = 'info', $amount = null)
    {
        return Notification::create([
            'type' => $type,
            'action' => $action,
            'title' => $title,
            'message' => $message,
            'data' => $data,
            'user_id' => auth()->id(),
            'user_name' => auth()->user()?->name,
            'badge_color' => $badgeColor,
            'amount' => $amount,
            'is_read' => false,
        ]);
    }

    public function logInscription($student, $registration, $amountPaid = 0)
    {
        $userName = auth()->user()?->name;
        $studentName = $student->first_name . ' ' . $student->last_name;

        $message = "{$userName} a inscrit l'étudiant {$studentName} (Matricule: {$student->matricule})";
        $title = "📝 Nouvelle inscription";

        if ($amountPaid > 0) {
            $message .= " avec un paiement de " . number_format($amountPaid, 0, ',', ' ') . " FCFA";
            return $this->logNotification('inscription', 'create', $title, $message, ['student_id' => $student->id], 'success', (string)$amountPaid);
        }

        return $this->logNotification('inscription', 'create', $title, $message, ['student_id' => $student->id], 'info');
    }

    // UNE SEULE MÉTHODE logPayment - Version complète
    public function logPayment($student, $amount, $paymentType = 'tuition', $paymentNumber = null)
    {
        $userName = auth()->user()?->name;
        $studentName = $student->first_name . ' ' . $student->last_name;
        $amountFormatted = number_format($amount, 0, ',', ' ');

        // Libellé du type de paiement
        $paymentTypeLabel = match($paymentType) {
            'inscription' => "frais d'inscription",
            'tuition' => 'la scolarité',
            'exam' => "les frais d'examen",
            default => 'un paiement',
        };

        $message = "{$userName} a enregistré un paiement de {$amountFormatted} FCFA pour {$paymentTypeLabel} de {$studentName}";

        if ($paymentNumber) {
            $message .= " (N° reçu: {$paymentNumber})";
        }

        $title = "💰 Paiement enregistré";

        $data = [
            'student_id' => $student->id,
            'payment_type' => $paymentType,
            'payment_number' => $paymentNumber,
        ];

        return $this->logNotification('payment', 'payment', $title, $message, $data, 'success', (string)$amount);
    }

    public function logGrade($teacher, $student, $course, $grade, $evaluationType)
    {
        $teacherName = $teacher->name;
        $studentName = $student->first_name . ' ' . $student->last_name;
        $courseName = $course->name;

        $message = "{$teacherName} a attribué la note de {$grade}/20 en {$courseName} à l'étudiant {$studentName} ({$evaluationType})";
        $title = "📊 Note attribuée";

        $this->logNotification('grade', 'create', $title, $message, [
            'student_id' => $student->id,
            'course_id' => $course->id,
            'grade' => $grade
        ], 'warning');
    }

    public function logUserAction($action, $targetUser, $details = '')
    {
        $userName = auth()->user()?->name;
        $targetName = $targetUser->name;

        $actions = [
            'create' => "{$userName} a créé l'utilisateur {$targetName}",
            'update' => "{$userName} a modifié l'utilisateur {$targetName}",
            'delete' => "{$userName} a supprimé l'utilisateur {$targetName}",
        ];

        $message = $actions[$action] ?? "{$userName} a effectué une action sur {$targetName}";
        $title = "👥 Gestion utilisateur";

        $this->logNotification('user', $action, $title, $message, ['target_user_id' => $targetUser->id], 'info');
    }
    public function logGradeChange($teacher, $student, $course, $period, $oldGrades, $newGrades)
    {
        $teacherName = $teacher->name;
        $studentName = $student->first_name . ' ' . $student->last_name;
        $courseName = $course->name;
        $periodLabel = $this->getPeriodLabel($period);

        $message = "{$teacherName} a modifié les notes de {$studentName} en {$courseName} ({$periodLabel})";
        $title = "📝 Modification de notes";

        // Détail des modifications
        $details = [];
        if (isset($oldGrades['cc_note']) || isset($newGrades['cc_note'])) {
            $oldCc = $oldGrades['cc_note'] ?? 'non saisie';
            $newCc = $newGrades['cc_note'] ?? 'non saisie';
            if ($oldCc != $newCc) {
                $details[] = "CC: {$oldCc} → {$newCc}";
            }
        }
        if (isset($oldGrades['exam_note']) || isset($newGrades['exam_note'])) {
            $oldExam = $oldGrades['exam_note'] ?? 'non saisie';
            $newExam = $newGrades['exam_note'] ?? 'non saisie';
            if ($oldExam != $newExam) {
                $details[] = "Examen: {$oldExam} → {$newExam}";
            }
        }
        if (isset($oldGrades['final_note']) || isset($newGrades['final_note'])) {
            $oldFinal = $oldGrades['final_note'] ?? 'non saisie';
            $newFinal = $newGrades['final_note'] ?? 'non saisie';
            if ($oldFinal != $newFinal) {
                $details[] = "Finale: {$oldFinal} → {$newFinal}";
            }
        }

        $data = [
            'student_id' => $student->id,
            'course_id' => $course->id,
            'period' => $period,
            'period_label' => $periodLabel,
            'old_grades' => $oldGrades,
            'new_grades' => $newGrades,
            'changes' => $details,
        ];

        return $this->logNotification('grade', 'update', $title, $message, $data, 'warning');
    }

    private function getPeriodLabel($period)
    {
        // À adapter selon la configuration
        return match($period) {
            1 => 'Semestre 1',
            2 => 'Semestre 2',
            3 => 'Trimestre 1',
            4 => 'Trimestre 2',
            default => 'Période ' . $period,
        };
    }
}
