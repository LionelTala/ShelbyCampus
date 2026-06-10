<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Licence extends Model
{
    protected $fillable = [
        'centre_id',
        'expires_at',
        'grace_days',
        'features',
        'status',
        'signature',
    ];

    protected $casts = [
        'expires_at' => 'date',
        'features' => 'array',
    ];

    public function isExpired(): bool
    {
        return Carbon::now()->gt($this->expires_at);
    }

    public function daysRemaining(): int
    {
        if ($this->isExpired()) {
            return -Carbon::now()->diffInDays($this->expires_at, false);
        }
        return Carbon::now()->diffInDays($this->expires_at);
    }

    public function isInGracePeriod(): bool
    {
        if (!$this->isExpired()) {
            return false;
        }
        $daysOverdue = Carbon::now()->diffInDays($this->expires_at, false);
        return $daysOverdue <= $this->grace_days;
    }

    public function getStatusLabel(): string
    {
        if ($this->status === 'suspended') {
            return 'Suspendue';
        }
        if ($this->isExpired()) {
            if ($this->isInGracePeriod()) {
                return 'Expirée (période de grâce)';
            }
            return 'Expirée';
        }
        $days = $this->daysRemaining();
        if ($days <= 30) {
            return 'Bientôt expirée';
        }
        return 'Active';
    }

    public function getStatusColor(): string
    {
        if ($this->status === 'suspended') {
            return 'error';
        }
        if ($this->isExpired()) {
            if ($this->isInGracePeriod()) {
                return 'warning';
            }
            return 'error';
        }
        $days = $this->daysRemaining();
        if ($days <= 30) {
            return 'warning';
        }
        return 'success';
    }
}
