<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = [
        'student_id',
        'registration_id',
        'payment_number',
        'payment_date',
        'amount',
        'reference',
        'payment_type',
        'notes',
        'receipt_path',
        'recorded_by',
    ];

    protected $casts = [
        'payment_date' => 'date',
        'amount' => 'decimal:0',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function registration(): BelongsTo
    {
        return $this->belongsTo(Registration::class);
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    public function getAmountFormatted(): string
    {
        return number_format($this->amount, 0, ',', ' ') . ' FCFA';
    }



    public function getPaymentTypeLabel(): string
    {
        return match($this->payment_type) {
            'inscription' => 'Frais d\'inscription',
            'tuition' => 'Scolarité',
            'exam' => 'Frais d\'examen',
            'other' => 'Autre',
            default => $this->payment_type,
        };
    }
}
