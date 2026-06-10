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
        Schema::create('evaluation_grids', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->foreignId('level_id')->constrained()->onDelete('cascade');
            $table->enum('period', [1, 2, 3, 4])->nullable();
            $table->decimal('passing_threshold', 5, 2)->default(10.00); // Moyenne minimale pour valider la grille
            $table->decimal('modulation_threshold', 5, 2)->default(8.00); // Note seuil pour la modulation (compensation)
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evaluation_grids');
    }
};
