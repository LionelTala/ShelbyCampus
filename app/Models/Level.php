<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Level extends Model
{
    protected $fillable = [
        'program_id',
        'name',
        'rank',
        'duration_months',
        'has_exam',
        'validation_rule',
        'validation_threshold',
        'allow_retake',
        'is_active',
        'tuition_fee',
    ];

    protected $casts = [
        'rank' => 'integer',
        'duration_months' => 'integer',
        'has_exam' => 'boolean',
        'validation_threshold' => 'decimal:2',
        'allow_retake' => 'boolean',
        'is_active' => 'boolean',
    ];

    // Relations
    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }


    public function courses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class, 'course_level')
                    ->withPivot('teacher_id', 'coefficient', 'hours_per_week', 'total_hours', 'semester', 'has_cc', 'has_exam')
                    ->withTimestamps();
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }

    /**
     * Calcule le nombre d'évaluations pour ce niveau
     * en fonction de la durée du niveau et du type d'évaluation du programme
     */
    public function getEvaluationsCount(): int
    {
        $program = $this->program;

        // Si le programme est de moins d'1 an, évaluation unique
        if ($program->duration_months < 12) {
            return 1;
        }

        // Nombre d'évaluations par an selon le type du programme
        $evaluationsPerYear = match($program->evaluation_type) {
            'annual' => 1,
            'semester' => 2,
            'trimester' => 4,
            'monthly' => 12,
            default => 1,
        };

        // Durée du niveau en années
        $years = $this->duration_months / 12;

        return ceil($evaluationsPerYear * $years);
    }

    /**
     * Description de la fréquence des évaluations pour ce niveau
     */
    public function getEvaluationsDescription(): string
    {
        $count = $this->getEvaluationsCount();

        if ($count === 1) {
            return "1 évaluation unique en fin de niveau";
        }

        $interval = round($this->duration_months / $count);
        return "{$count} évaluations (1 tous les {$interval} mois)";
    }

    public function getTuitionFeeFormatted(): string
    {
        if (!$this->tuition_fee) {
            return 'Non défini';
        }
        return number_format($this->tuition_fee, 0, ',', ' ') . ' FCFA';
    }

    /**
     * Libellé de la règle de validation
     */
    public function getValidationRuleLabel(): string
    {
        $mode = $this->validation_rule === 'average' ? 'Moyenne générale' : 'Note minimale par matière';
        return "{$mode} ≥ " . number_format($this->validation_threshold, 1) . "/20";
    }

    /**
     * Version courte pour l'affichage
     */
    public function getValidationRuleShort(): string
    {
        $mode = $this->validation_rule === 'average' ? 'Moy ≥' : 'Note ≥';
        return "{$mode} " . number_format($this->validation_threshold, 1);
    }

    public function getStatusBadge(): string
    {
        if ($this->is_active) {
            return '<span class="badge badge-success">Actif</span>';
        }
        return '<span class="badge badge-error">Inactif</span>';
    }

    public function getExamBadge(): string
    {
        if ($this->has_exam) {
            return '<span class="badge badge-info">Avec examen</span>';
        }
        return '<span class="badge badge-ghost">Sans examen</span>';
    }



    public function courseLevels(): HasMany
    {
        return $this->hasMany(CourseLevel::class, 'level_id');
    }
}
