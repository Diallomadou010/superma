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
        Schema::create('ligne_ventes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vente_id')->constrained('ventes')->cascadeOnUpdate()->cascadeOnDelete();
            $table->foreignId('produit_id')->constrained('produits')->cascadeOnUpdate()->cascadeOnDelete();
            $table->integer('quantite')->default(1);
            $table->decimal('prix_unitaire', 13, 2)->default(0);
            $table->decimal('prix_total', 13, 2)->default(0);
            $table->decimal('remise', 13, 2)->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ligne_ventes');
    }
};
