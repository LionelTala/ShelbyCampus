<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CourseLevel extends Model
{
    protected $table = 'course_level';

    protected $fillable = [
        'course_id',
        'level_id',
        'teacher_id',
        'coefficient',
        'hours_per_week',
        'total_hours',
        'semester',
        'has_cc',
        'has_exam',
    ];

    protected $casts = [
        'coefficient' => 'decimal:1',
        'has_cc' => 'boolean',
        'has_exam' => 'boolean',
    ];

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function level(): BelongsTo
    {
        return $this->belongsTo(Level::class);
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function evaluationGrids(): HasMany
    {
        return $this->hasMany(EvaluationGridCourse::class, 'course_level_id');
    }
}
