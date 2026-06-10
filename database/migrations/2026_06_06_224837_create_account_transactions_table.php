<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('account_transactions', function (Blueprint $table) {
            $table->id();
            $table->string('transaction_number')->unique();
            $table->enum('type', ['income', 'expense']); // income = entrée, expense = sortie
            $table->string('category'); // inscription, scolarite, salaire, fourniture, etc.
            $table->decimal('amount', 15, 0);
            $table->decimal('balance_after', 15, 0); // Solde après transaction
            $table->string('description')->nullable();
            $table->foreignId('payment_id')->nullable()->constrained()->onDelete('set null'); // Lien avec paiement
            $table->foreignId('user_id')->constrained(); // Qui a fait la transaction
            $table->date('transaction_date');
            $table->timestamps();

            $table->index(['type', 'transaction_date']);
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('account_transactions');
    }
};
