<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Registration extends Model
{
    protected $fillable = [
        'student_id',
        'program_id',
        'level_id',
        'academic_year_id',
        'registration_date',
        'registration_number',
        'amount_paid',
        'remaining_amount',
        'document_path',
        'payment_status',
        'status',
    ];

    protected $casts = [
        'registration_date' => 'date',
        'amount_paid' => 'decimal:0',
        'remaining_amount' => 'decimal:0',
    ];

    // Relations
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    public function level(): BelongsTo
    {
        return $this->belongsTo(Level::class);
    }

    // RELATION MANQUANTE - AJOUTER CECI
    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class, 'academic_year_id');
    }

    // Accesseurs
    public function getPaymentStatusBadge(): string
    {
        return match($this->payment_status) {
            'pending' => '<span class="badge badge-warning">En attente</span>',
            'partial' => '<span class="badge badge-info">Partiel</span>',
            'paid' => '<span class="badge badge-success">Payé</span>',
            default => '<span class="badge badge-ghost">-</span>',
        };
    }

    public function getStatusBadge(): string
    {
        return match($this->status) {
            'enrolled' => '<span class="badge badge-primary">Inscrit</span>',
            'validated' => '<span class="badge badge-success">Validé</span>',
            'failed' => '<span class="badge badge-error">Échec</span>',
            'retaking' => '<span class="badge badge-warning">Redouble</span>',
            default => '<span class="badge badge-ghost">-</span>',
        };
    }
    public function grades(): HasMany
    {
        return $this->hasMany(Grade::class);
    }

    public function getAverageByPeriod($period = null): ?float
    {
        $query = $this->grades()->where('status', 'published');

        if ($period !== null) {
            $query->where('period', $period);
        }

        $grades = $query->get();

        if ($grades->count() === 0) {
            return null;
        }

        $total = 0;
        $totalCoeff = 0;

        foreach ($grades as $grade) {
            $courseLevel = $grade->courseLevel;
            if ($courseLevel) {
                $total += ($grade->final_note ?? $grade->note) * $courseLevel->coefficient;
                $totalCoeff += $courseLevel->coefficient;
            }
        }

        if ($totalCoeff === 0) {
            return null;
        }

        return round($total / $totalCoeff, 2);
    }

    public function getOverallAverage(): ?float
    {
        return $this->getAverageByPeriod();
    }
}
