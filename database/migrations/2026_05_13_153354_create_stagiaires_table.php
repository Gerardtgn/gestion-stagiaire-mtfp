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
        Schema::create('stagiaires', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('email')->nullable();
            $table->string('telephone')->nullable();
            $table->string('sexe');
            $table->string('ecole')->nullable();
            $table->string('filiere')->nullable();
            $table->string('niveau')->nullable();
            $table->date('date_debut');
            $table->date('date_fin');
            $table->enum('statut', [
                'en cours',
                'terminé',
                'suspendu',
                'archivé',
                'restoré',
            ])->default('en cours');
            $table->string('certificat')->nullable();
             $table->foreignId('departement_id')
                ->constrained()
                ->nullOnDelete();

            $table->foreignId('encadreur_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();
                $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stagiaires');
    }
};
