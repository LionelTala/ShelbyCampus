<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('registration_id')->constrained()->onDelete('cascade');
            $table->foreignId('course_level_id')->constrained('course_level')->onDelete('cascade');
            $table->foreignId('academic_year_id')->constrained()->onDelete('cascade');

            // Période d'évaluation
            $table->integer('period')->nullable(); // 1,2,3,4 (semestre/trimestre)
            $table->enum('evaluation_type', ['cc', 'exam', 'final'])->default('final');

            // Notes
            $table->decimal('note', 5, 2)->nullable();
            $table->decimal('cc_note', 5, 2)->nullable();
            $table->decimal('exam_note', 5, 2)->nullable();
            $table->decimal('final_note', 5, 2)->nullable(); // Note calculée selon pondération

            // Statut
            $table->enum('status', ['draft', 'published'])->default('draft');
            $table->foreignId('recorded_by')->constrained('users');
            $table->timestamps();

            // Un étudiant ne peut avoir qu'une note par matière/période
            $table->unique(['registration_id', 'course_level_id', 'period', 'evaluation_type'], 'unique_grade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grades');
    }
};
