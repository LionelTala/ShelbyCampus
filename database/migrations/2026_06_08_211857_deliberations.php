<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('deliberations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('registration_id')->constrained()->onDelete('cascade');
            $table->foreignId('level_id')->constrained();
            $table->foreignId('academic_year_id')->constrained();
            $table->json('grid_results')->nullable(); // Résultats par grille
            $table->decimal('total_credits', 5, 1)->default(0);
            $table->decimal('total_credits_obtained', 5, 1)->default(0);
            $table->decimal('average', 5, 2)->nullable();
            $table->enum('decision', ['admitted', 'retake', 'failed', 'graduated'])->nullable();
            $table->text('details')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deliberations');
    }
};
