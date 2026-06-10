<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('promotion_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained();
            $table->foreignId('from_level_id')->nullable()->constrained('levels');
            $table->foreignId('to_level_id')->nullable()->constrained('levels');
            $table->foreignId('academic_year_id')->constrained();
            $table->enum('decision', ['admitted', 'graduated', 'retaking', 'failed']);
            $table->decimal('average', 5, 2)->nullable();
            $table->decimal('credits_percentage', 5, 2)->nullable();
            $table->text('details')->nullable();
            $table->foreignId('processed_by')->constrained('users');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('promotion_logs');
    }
};
