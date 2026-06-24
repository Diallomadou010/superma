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
        Schema::create('vente_details', function (Blueprint $table) {
            $table->id();

            // Relations
            $table->foreignId('vente_id')
                ->constrained('ventes')
                ->cascadeOnDelete();

            $table->foreignId('produit_id')
                ->constrained('products')
                ->cascadeOnDelete();

            // Données métier
            $table->unsignedInteger('quantite');
            $table->decimal('prix_unitaire', 10, 2);
            $table->decimal('sous_total', 10, 2);

            $table->timestamps();

            // Optionnel mais recommandé
            $table->index(['vente_id']);
            $table->index(['produit_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vente_details');
    }
};
