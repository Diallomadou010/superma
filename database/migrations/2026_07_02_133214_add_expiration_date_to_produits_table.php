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
        Schema::table('produits', function (Blueprint $table) {
            $table->date('date_expiration')->nullable()->comment('Date d\'expiration du produit');
            $table->boolean('alerte_expiration')->default(false)->comment('Alerte si expiration < 7 jours');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('produits', function (Blueprint $table) {
            $table->dropColumn(['date_expiration', 'alerte_expiration']);
        });
    }
};
