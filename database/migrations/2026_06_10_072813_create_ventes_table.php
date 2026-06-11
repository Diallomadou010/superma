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
            $table->foreignId('client_id')->nullable()->constrained('clients')->nullOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnUpdate()->cascadeOnDelete();
            $table->timestamp('date')->useCurrent();
            $table->decimal('sous_total', 13, 2)->default(0);
            $table->decimal('taxe', 13, 2)->default(0);
            $table->decimal('remise', 13, 2)->default(0);
            $table->decimal('total', 13, 2)->default(0);
            $table->string('methode_paiement')->default('espece');
            $table->string('statut')->default('terminee');
            $table->text('notes')->nullable();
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
