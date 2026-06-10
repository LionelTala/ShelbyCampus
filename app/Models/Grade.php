<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Grade extends Model
{
    protected $fillable = [
        'registration_id',
        'course_level_id',
        'academic_year_id',
        'period',
        'evaluation_type',
        'note',
        'cc_note',
        'exam_note',
        'final_note',
        'status',
        'recorded_by',
    ];

    protected $casts = [
        'note' => 'decimal:2',
        'cc_note' => 'decimal:2',
        'exam_note' => 'decimal:2',
        'final_note' => 'decimal:2',
    ];

    public function registration(): BelongsTo
    {
        return $this->belongsTo(Registration::class);
    }

    public function courseLevel(): BelongsTo
    {
        return $this->belongsTo(CourseLevel::class);
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    // Calculer la note finale selon la pondération du programme
    public function calculateFinalNote($program)
    {
        if ($program->grading_mode === 'weighted') {
            $this->final_note = round(
                ($this->cc_note * $program->cc_weight / 100) +
                ($this->exam_note * $program->exam_weight / 100),
                2
            );
        } else {
            $this->final_note = $this->exam_note;
        }
        return $this->final_note;
    }

    public function getStatusBadge(): string
    {
        if ($this->status === 'published') {
            return '<span class="badge badge-success">Publiée</span>';
        }
        return '<span class="badge badge-warning">Brouillon</span>';
    }
}
