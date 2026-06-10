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
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->string('type'); // inscription, paiement, note, user, etc.
            $table->string('action'); // create, update, delete, payment, grade
            $table->string('title');
            $table->text('message');
            $table->json('data')->nullable(); // Données supplémentaires
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null'); // Qui a fait l'action
            $table->string('user_name')->nullable(); // Nom pour historique même si user supprimé
            $table->string('badge_color')->default('info'); // success, warning, error, info
            $table->string('amount')->nullable(); // Pour les montants financiers
            $table->boolean('is_read')->default(false);
            $table->timestamp('read_at')->nullable();
            $table->timestamps();

            // Index pour les recherches
            $table->index(['type', 'created_at']);
            $table->index('is_read');
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
