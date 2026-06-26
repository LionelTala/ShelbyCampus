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
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->foreignId('program_id')->constrained();
            $table->foreignId('level_id')->constrained();
            $table->foreignId('academic_year_id')->constrained();

            $table->date('registration_date');
            $table->string('registration_number')->unique();
            $table->decimal('amount_paid', 10, 0)->default(0);
            $table->decimal('remaining_amount', 10, 0)->nullable();
            $table->enum('payment_status', ['pending', 'partial', 'paid'])->default('pending');
            $table->enum('status', ['enrolled', 'validated', 'failed', 'retaking','graduated'])->default('enrolled');
            $table->string('document_path')->nullable(); // chemin vers les documents justificatifs

            $table->timestamps();

            $table->unique(['student_id', 'level_id', 'academic_year_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('registrations');
    }
};
