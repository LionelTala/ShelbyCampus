<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CashAccount extends Model
{
    protected $fillable = ['balance', 'total_income', 'total_expense'];

    protected $casts = [
        'balance' => 'decimal:0',
        'total_income' => 'decimal:0',
        'total_expense' => 'decimal:0',
    ];

    public static function getBalance(): float
    {
        $account = self::first();
        if (!$account) {
            $account = self::create(['balance' => 0, 'total_income' => 0, 'total_expense' => 0]);
        }
        return $account->balance;
    }

    public static function addIncome($amount, $category, $description = null, $paymentId = null): AccountTransaction
    {
        $account = self::first();
        if (!$account) {
            $account = self::create(['balance' => 0, 'total_income' => 0, 'total_expense' => 0]);
        }

        $newBalance = $account->balance + $amount;
        $newTotalIncome = $account->total_income + $amount;

        $account->update([
            'balance' => $newBalance,
            'total_income' => $newTotalIncome,
        ]);

        $transactionNumber = 'INC-' . date('Y') . '-' . str_pad(AccountTransaction::max('id') + 1, 6, '0', STR_PAD_LEFT);

        return AccountTransaction::create([
            'transaction_number' => $transactionNumber,
            'type' => 'income',
            'category' => $category,
            'amount' => $amount,
            'balance_after' => $newBalance,
            'description' => $description,
            'payment_id' => $paymentId,
            'user_id' => auth()->id(),
            'transaction_date' => now(),
        ]);
    }

    public static function addExpense($amount, $category, $description = null): AccountTransaction
    {
        $account = self::first();
        if (!$account) {
            $account = self::create(['balance' => 0, 'total_income' => 0, 'total_expense' => 0]);
        }

        $newBalance = $account->balance - $amount;
        $newTotalExpense = $account->total_expense + $amount;

        $account->update([
            'balance' => $newBalance,
            'total_expense' => $newTotalExpense,
        ]);

        $transactionNumber = 'EXP-' . date('Y') . '-' . str_pad(AccountTransaction::max('id') + 1, 6, '0', STR_PAD_LEFT);

        return AccountTransaction::create([
            'transaction_number' => $transactionNumber,
            'type' => 'expense',
            'category' => $category,
            'amount' => $amount,
            'balance_after' => $newBalance,
            'description' => $description,
            'payment_id' => null,
            'user_id' => auth()->id(),
            'transaction_date' => now(),
        ]);
    }
}
