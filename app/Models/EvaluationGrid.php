<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EvaluationGrid extends Model
{
    protected $fillable = [
        'code',
        'name',
        'description',
        'level_id',
        'period',
        'passing_threshold',
        'modulation_threshold',
        'is_active',
    ];

    protected $casts = [
        'passing_threshold' => 'decimal:2',
        'modulation_threshold' => 'decimal:2',
        'is_active' => 'boolean',
        'period' => 'integer',
    ];

    // Relations
    public function level(): BelongsTo
    {
        return $this->belongsTo(Level::class);
    }
    public function getPeriodLabel(): string
    {
        $program = $this->level?->program;
        $evaluationType = $program?->evaluation_type ?? 'annual';

        if ($evaluationType === 'semester') {
            return match($this->period) {
                1 => 'Semestre 1',
                2 => 'Semestre 2',
                default => 'Période ' . ($this->period ?? '?'),
            };
        } elseif ($evaluationType === 'trimester') {
            return match($this->period) {
                1 => 'Trimestre 1',
                2 => 'Trimestre 2',
                3 => 'Trimestre 3',
                default => 'Période ' . ($this->period ?? '?'),
            };
        } elseif ($evaluationType === 'monthly') {
            return match($this->period) {
                1 => 'Mois 1-3',
                2 => 'Mois 4-6',
                3 => 'Mois 7-9',
                4 => 'Mois 10-12',
                default => 'Période ' . ($this->period ?? '?'),
            };
        }

        return 'Évaluation unique';
    }

    public function gridCourses(): HasMany
    {
        return $this->hasMany(EvaluationGridCourse::class);
    }

    // Accesseurs
    public function getTotalCoursesCount(): int
    {
        return $this->gridCourses()->count();
    }

    public function getTotalCredits(): float
    {
        return $this->gridCourses()->sum('credit');
    }

    public function getStatusBadge(): string
    {
        if ($this->is_active) {
            return '<span class="badge badge-success">Active</span>';
        }
        return '<span class="badge badge-error">Inactive</span>';
    }

    // Calcul de la moyenne pondérée de la grille
    // public function calculateWeightedAverage($studentId)
    // {
    //     $totalWeightedPoints = 0;
    //     $totalCredits = 0;

    //     foreach ($this->gridCourses as $gridCourse) {
    //         // Récupérer la note de l'étudiant pour cette matière
    //         $courseLevel = $gridCourse->courseLevel;
    //         if ($courseLevel) {
    //             $grade = Grade::where('student_id', $studentId)
    //                 ->where('course_level_id', $courseLevel->id)
    //                 ->first();

    //             if ($grade) {
    //                 $totalWeightedPoints += $grade->final_grade * $gridCourse->credit;
    //                 $totalCredits += $gridCourse->credit;
    //             }
    //         }
    //     }

    //     if ($totalCredits > 0) {
    //         return round($totalWeightedPoints / $totalCredits, 2);
    //     }

    //     return null;
    // }

    // Vérifier si l'étudiant valide la grille
    public function isPassed($studentId)
    {
        $average = $this->calculateWeightedAverage($studentId);

        if ($average === null) {
            return false;
        }

        return $average >= $this->passing_threshold;
    }

    // Vérifier la modulation (compensation) pour chaque matière
    // public function checkModulation($studentId)
    // {
    //     $results = [];
    //     $allModulated = true;

    //     foreach ($this->gridCourses as $gridCourse) {
    //         $courseLevel = $gridCourse->courseLevel;
    //         if ($courseLevel) {
    //             $grade = Grade::where('student_id', $studentId)
    //                 ->where('course_level_id', $courseLevel->id)
    //                 ->first();

    //             $note = $grade ? $grade->final_grade : null;
    //             $minNote = $gridCourse->min_note;
    //             $isBelowMin = $note !== null && $minNote !== null && $note < $minNote;

    //             $results[] = [
    //                 'course_name' => $courseLevel->course->name,
    //                 'credit' => $gridCourse->credit,
    //                 'note' => $note,
    //                 'min_note' => $minNote,
    //                 'is_valid' => !$isBelowMin,
    //             ];

    //             if ($isBelowMin && $note < $this->modulation_threshold) {
    //                 $allModulated = false;
    //             }
    //         }
    //     }

    //     return [
    //         'all_modulated' => $allModulated,
    //         'details' => $results,
    //     ];
    // }
}
