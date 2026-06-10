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
        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nom de la formation
            $table->text('description')->nullable();
            $table->integer('duration_months'); // Durée en mois (3, 6, 12, 24, 36...)
            $table->integer('number_of_levels'); // Nombre de niveaux (1, 2, 3...)

            // Type d'évaluation
            $table->enum('evaluation_type', [
                'annual',      // Annuel (1 fois par an)
                'semester',    // Semestriel (2 fois par an)
                'trimester',   // Trimestriel (3 fois par an)
                'monthly'      // Mensuel (12 fois par an)
            ])->default('semester');

            // Mode de calcul des notes
            $table->enum('grading_mode', [
                'simple',      // Note simple (ex: 15/20)
                'weighted'     // Pondéré (CC + Examen)
            ])->default('simple');
            $table->string('shortcode', 10)->unique(); // Ex: GL, GEA, RGL

            // Pour le mode pondéré
            $table->integer('cc_weight')->nullable()->default(30); // % pour le CC
            $table->integer('exam_weight')->nullable()->default(70); // % pour l'examen

            // Statut
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('programs');
    }
};
