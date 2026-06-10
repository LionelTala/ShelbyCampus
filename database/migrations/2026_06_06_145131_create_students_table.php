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
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('matricule')->unique(); // 26GL17384
            $table->string('first_name');
            $table->string('last_name');
            $table->date('birth_date');
            $table->string('birth_place')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('nationalite')->nullable();
            $table->string('region')->nullable();
            $table->string('num_cni')->nullable();
            $table->enum('sexe',['Masculin','Feminin'])->nullable();
            $table->string('address')->nullable();
            $table->string('photo')->nullable(); // Chemin photo
            $table->string('parent_name')->nullable();
            $table->string('parent_phone')->nullable();

            // Statut
            $table->enum('status', ['pending', 'active', 'archived', 'graduated', 'expelled'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
