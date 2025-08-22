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
        Schema::create('teams', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nom de l'équipe
            $table->string('slug')->unique()->nullable(); // URL friendly name (ex: real-madrid)
            $table->text('description')->nullable();
            $table->string('logo')->nullable(); // chemin vers le logo
            $table->year('founded')->nullable(); // année de création
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('teams');
    }
};
