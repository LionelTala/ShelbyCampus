<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Program extends Model
{
    protected $fillable = [
        'name',
        'description',
        'duration_months',
        'number_of_levels',
        'evaluation_type',
        'grading_mode',
        'cc_weight',
        'exam_weight',
        'is_active',
        'shortcode',

    ];

    protected $casts = [
        'duration_months' => 'integer',
        'number_of_levels' => 'integer',
        'cc_weight' => 'integer',
        'exam_weight' => 'integer',
        'is_active' => 'boolean',
    ];

    public function levels(): HasMany
    {
        return $this->hasMany(Level::class);
    }

    // public function students(): HasMany
    // {
    //     return $this->hasMany(Student::class);
    // }

    // Vérifier si la formation dure moins d'1 an
    public function isLessThanOneYear(): bool
    {
        return $this->duration_months < 12;
    }

    // Libellé du type d'évaluation (adapté à la durée)
    public function getEvaluationTypeLabel(): string
    {
        // Pour les formations de moins d'1 an, on affiche "Unique"
        if ($this->isLessThanOneYear()) {
            return 'Unique (1 seule évaluation)';
        }

        return match($this->evaluation_type) {
            'annual' => 'Unique (1 seule évaluation)',
            'semester' => 'Semestriel (2 fois/an)',
            'trimester' => 'Trimestriel (4 fois/an)',
            'monthly' => 'Mensuel (12 fois/an)',
            default => 'Non défini',
        };
    }

    // Nombre total d'évaluations sur toute la formation
    public function getTotalEvaluationsCount(): int
    {
        // Pour les formations de moins d'1 an, toujours 1 seule évaluation
        if ($this->isLessThanOneYear()) {
            return 1;
        }

        $evaluationsPerYear = match($this->evaluation_type) {
            'annual' => 1,
            'semester' => 2,
            'trimester' => 4,
            'monthly' => 12,
            default => 1,
        };

        $years = ceil($this->duration_months / 12);

        return $evaluationsPerYear * $years;
    }

    public function getGradingModeLabel(): string
    {
        if ($this->grading_mode === 'weighted') {
            return "Pondéré (CC {$this->cc_weight}% / Examen {$this->exam_weight}%)";
        }
        return 'Note simple (100% examen)';
    }

    public function getDurationLabel(): string
    {
        $months = $this->duration_months;
        if ($months < 12) {
            return "{$months} mois";
        }
        $years = floor($months / 12);
        $remainingMonths = $months % 12;
        if ($remainingMonths > 0) {
            return "{$years} an(s) et {$remainingMonths} mois";
        }
        return "{$years} an(s)";
    }

    public function getFrequencyDescription(): string
    {
        $total = $this->getTotalEvaluationsCount();
        $months = $this->duration_months;

        if ($total === 1) {
            return "Évaluation unique en fin de formation";
        }

        $interval = round($months / $total);
        return "{$total} évaluations (1 tous les {$interval} mois)";
    }

    public function getStatusBadge(): string
    {
        if ($this->is_active) {
            return '<span class="badge badge-success">Active</span>';
        }
        return '<span class="badge badge-error">Inactive</span>';
    }
    public function getShortcodeLabel(): string
    {
        return $this->shortcode ?: 'N/A';
    }
}
