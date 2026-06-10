<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notification extends Model
{
    protected $fillable = [
        'type',
        'action',
        'title',
        'message',
        'data',
        'user_id',
        'user_name',
        'badge_color',
        'amount',
        'is_read',
        'read_at',
    ];

    protected $casts = [
        'data' => 'array',
        'is_read' => 'boolean',
        'read_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function markAsRead()
    {
        $this->update([
            'is_read' => true,
            'read_at' => now(),
        ]);
    }

    public function getBadgeClass(): string
    {
        return match($this->badge_color) {
            'success' => 'badge-success',
            'warning' => 'badge-warning',
            'error' => 'badge-error',
            default => 'badge-info',
        };
    }

    public function getFormattedAmount(): string
    {
        if (!$this->amount) return '';
        $amount = number_format($this->amount, 0, ',', ' ');
        $sign = in_array($this->action, ['payment', 'deposit']) ? '+' : '';
        return "{$sign}{$amount} FCFA";
    }
}
