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
        Schema::create('schools', function (Blueprint $table) {
            $table->id();
            $table->string('name')->default('Mon Centre de Formation');
            $table->string('logo')->nullable(); // chemin du logo
            $table->string('primary_color')->default('#2563EB'); // bleu par défaut
            $table->string('secondary_color')->default('#7C3AED'); // violet par défaut
            $table->string('footer_text')->nullable(); // texte pied de page
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('address')->nullable();
            $table->string('sync_url')->nullable(); // URL de synchronisation
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('schools');
    }
};
