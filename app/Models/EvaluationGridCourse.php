<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EvaluationGridCourse extends Model
{
    protected $table = 'evaluation_grid_courses';

    protected $fillable = [
        'evaluation_grid_id',
        'course_level_id',
        'credit',
        'min_note',
    ];

    protected $casts = [
        'credit' => 'decimal:1',
        'min_note' => 'decimal:2',
    ];

    public function evaluationGrid(): BelongsTo
    {
        return $this->belongsTo(EvaluationGrid::class);
    }

    public function courseLevel(): BelongsTo
    {
        return $this->belongsTo(CourseLevel::class, 'course_level_id');
    }
}
