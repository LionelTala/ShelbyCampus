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
        Schema::create('levels', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_id')->constrained()->onDelete('cascade');
            $table->string('name'); // Niveau 1, Niveau 2, Bac 1, etc.
            $table->integer('rank')->default(1); // Ordre (1, 2, 3...)
            $table->integer('duration_months')->default(12); // Durée de ce niveau
            $table->boolean('has_exam')->default(true); // Examen de fin de niveau ?

            // Règle de validation pour passer au niveau supérieur
            $table->enum('validation_rule', ['average', 'minimum'])->default('average');
            // average = moyenne générale, minimum = note minimale par matière
            $table->decimal('validation_threshold', 5, 2)->default(10.00); // Note seuil (ex: 10/20)
            $table->boolean('allow_retake')->default(true); // Autoriser le redoublement ?
            $table->decimal('tuition_fee', 10, 0)->nullable();
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('levels');
    }
};
