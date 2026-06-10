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
        Schema::create('licences', function (Blueprint $table) {
            $table->id();
            $table->string('centre_id')->unique(); // identifiant unique du centre
            $table->date('expires_at'); // date d'expiration
            $table->integer('grace_days')->default(7); // jours de grâce
            $table->json('features')->nullable(); // fonctionnalités activées
            $table->string('status')->default('active'); // active, expired, suspended
            $table->string('signature')->nullable();
            $table->string('sync_url')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('licences');
    }
};
