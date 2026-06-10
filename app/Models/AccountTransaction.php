<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AccountTransaction extends Model
{
    protected $fillable = [
        'transaction_number',
        'type',
        'category',
        'amount',
        'balance_after',
        'description',
        'payment_id',
        'user_id',
        'transaction_date',
    ];

    protected $casts = [
        'amount' => 'decimal:0',
        'balance_after' => 'decimal:0',
        'transaction_date' => 'date',
    ];

    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getAmountFormatted(): string
    {
        $sign = $this->type === 'income' ? '+' : '-';
        return $sign . ' ' . number_format($this->amount, 0, ',', ' ') . ' FCFA';
    }
}
