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
        Schema::create('course_level', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->onDelete('cascade');
            $table->foreignId('level_id')->constrained()->onDelete('cascade');
            $table->foreignId('teacher_id')->nullable()->constrained('users')->onDelete('set null');
            $table->decimal('coefficient', 3, 1)->default(1.0);
            $table->integer('hours_per_week')->nullable();
            $table->integer('total_hours')->nullable();
            $table->enum('semester', [1, 2])->nullable();
            $table->boolean('has_cc')->default(true);
            $table->boolean('has_exam')->default(true);
            $table->timestamps();

            $table->unique(['course_id', 'level_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('course_level');
    }
};
