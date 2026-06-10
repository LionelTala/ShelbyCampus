<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Course extends Model
{
    protected $fillable = [
        'code',
        'name',
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function levels(): BelongsToMany
    {
        return $this->belongsToMany(Level::class, 'course_level')
                    ->withPivot('teacher_id', 'coefficient', 'hours_per_week', 'total_hours', 'semester', 'has_cc', 'has_exam')
                    ->withTimestamps();
    }
}
