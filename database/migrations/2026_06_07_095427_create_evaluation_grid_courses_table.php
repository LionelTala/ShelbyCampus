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
        Schema::create('evaluation_grid_courses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('evaluation_grid_id')->constrained()->onDelete('cascade');
            $table->foreignId('course_level_id')->constrained('course_level')->onDelete('cascade');
            $table->decimal('credit')->default(1.0);
            $table->decimal('min_note', 5, 2)->nullable();
            $table->timestamps();

            // Raccourcir le nom de l'index unique
            $table->unique(['evaluation_grid_id', 'course_level_id'], 'egc_grid_course_unique');
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evaluation_grid_courses');
    }
};
