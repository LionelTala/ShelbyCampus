<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('level_id')->constrained()->onDelete('cascade');
            $table->foreignId('academic_year_id')->constrained();
            $table->integer('period'); // 1,2,3,4 (semestre/trimestre)
            $table->enum('day_of_week', ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday'])->default('monday');
            $table->time('start_time');
            $table->time('end_time');
            $table->foreignId('course_level_id')->constrained('course_level')->onDelete('cascade');
            $table->foreignId('teacher_id')->nullable()->constrained('users')->onDelete('set null');
            $table->string('room')->nullable();
            $table->string('color')->nullable();
            $table->timestamps();

            // Un cours ne peut pas être programmé deux fois au même moment pour le même niveau
            //$table->unique(['level_id', 'academic_year_id', 'period', 'day_of_week', 'start_time']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};
