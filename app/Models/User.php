<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

#[Fillable(['name', 'email', 'password','role','is_master'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;
    use \App\Traits\Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_master' => 'boolean',
        ];
    }
    public function isSuperAdmin(): bool
    {
        return $this->is_master === true || $this->role === 'super_admin';
    }
    public function isAdminCentre(): bool
    {
        return $this->role === 'admin_centre';
    }
    public function isTeacher(): bool
    {
        return $this->role === 'teacher';
    }
    public function isScolarite(): bool
    {
        return $this->role === 'scolarite';
    }


    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function canManageUsers(): bool
    {
        return $this->isSuperAdmin() || $this->isAdminCentre();
    }
    public function canManageFormations(): bool
    {
        return $this->isSuperAdmin() || $this->isAdminCentre() || $this->isAdmin();
    }
    public function canManagerScolarite(): bool
    {
        return $this->isScolarite() || $this->isAdminCentre() || $this->isSuperAdmin();
    }
    public function canManageNote():bool{
        return $this->isSuperAdmin() || $this->isAdminCentre() || $this->isTeacher() ;
    }
    public function taughtCourses()
    {
        return $this->belongsToMany(Course::class, 'course_level', 'teacher_id', 'course_id')
                    ->withPivot('level_id', 'coefficient', 'hours_per_week', 'total_hours', 'semester')
                    ->withTimestamps();
    }


    /**
     * Get the user's initials
     */
    public function initials(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->take(2)
            ->map(fn ($word) => Str::substr($word, 0, 1))
            ->implode('');
    }
}
