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
        Schema::create('fournisseurs', function (Blueprint $table) {
            $table->id();
            $table->string('nom'); // le nom de la societé ou prestation
            $table->string('contact')->nullable(); //  Nom de la personne responsable
            $table->string('adresse')->nullable();;
            $table->string('email')->nullable();;
            $table->enum('types', ['materiel_medicale', 'pharmaceutiques', 'services', 'maintenance', 'autres']);
            $table->text('notes')->nullable(); // // pour infos utiles : délais, fiabilité, etc. 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fournisseurs');
    }
};
