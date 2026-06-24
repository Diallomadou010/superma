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
        Schema::create('ventes', function (Blueprint $table) {
            $table->id();

            // Caissier / utilisateur qui réalise la vente
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            // Client (optionnel)
            $table->foreignId('client_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            // Référence unique de la vente (ex: VTE-0001)
            $table->string('reference')->unique();

            // Montants
            $table->decimal('total', 10, 2)->default(0);
            $table->decimal('montant_paye', 10, 2)->default(0);
            $table->decimal('reste', 10, 2)->default(0);

            // Statut de la vente
            $table->enum('statut', ['en_attente', 'payee', 'annulee'])
                ->default('en_attente');

            // Date réelle de la vente
            $table->timestamp('date_vente')->useCurrent();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ventes');
    }
};
