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
       Schema::create('depenses', function (Blueprint $table) {
    $table->id();
    $table->string('description');
    $table->decimal('montant', 10, 2);
    $table->date('date');
    $table->enum('type', ['salaire', 'achat', 'entretien', 'autre']);

     // Si la dépense est le salaire d'un employé du cabinet
    $table->foreignId('personnel_id')->nullable()->constrained('personnels')->onDelete('set null');
    
  // Si la dépense provient d'un fournisseur externe
    $table->foreignId('fournisseur_id')->nullable()->constrained('fournisseurs')->onDelete('set null');
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('depenses');
    }
};
