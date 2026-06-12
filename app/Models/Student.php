<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Student extends Model
{
    protected $fillable = [
        'matricule',
        'first_name',
        'last_name',
        'birth_date',
        'birth_place',
        'phone',
        'email',
        'address',
        'photo',
        'parent_name',
        'parent_phone',
        'status',
        'sexe',
        'nationalite',
        'region',
        'num_cni'
    ];

    protected $casts = [
        'birth_date' => 'date',
    ];

    // Accesseurs
    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    public function getStatusBadge(): string
    {
        return match($this->status) {
            'pending' => '<span class="badge badge-warning">En attente</span>',
            'active' => '<span class="badge badge-success">Actif</span>',
            'archived' => '<span class="badge badge-info">Archivé</span>',
            'graduated' => '<span class="badge badge-primary">Diplômé</span>',
            'expelled' => '<span class="badge badge-error">Exclu</span>',
            default => '<span class="badge badge-ghost">Inconnu</span>',
        };
    }

    // Relations
    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }

    public function programs(): BelongsToMany
    {
        return $this->belongsToMany(Program::class, 'registrations')
                    ->withPivot('level_id', 'registration_date', 'status', 'amount_paid');
    }

    public function levels(): BelongsToMany
    {
        return $this->belongsToMany(Level::class, 'registrations')
                    ->withPivot('registration_date', 'status', 'amount_paid');
    }

    // Génération du matricule
    public static function generateMatricule($programShortcode): string
    {
        $year = date('y'); // 26 pour 2026
        $lastStudent = self::where('matricule', 'like', "{$year}{$programShortcode}%")
            ->orderBy('id', 'desc')
            ->first();

        if ($lastStudent) {
            $lastNumber = intval(substr($lastStudent->matricule, -5));
            $newNumber = str_pad($lastNumber + 1, 5, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '00001';
        }

        return "{$year}{$programShortcode}{$newNumber}";
    }
}
