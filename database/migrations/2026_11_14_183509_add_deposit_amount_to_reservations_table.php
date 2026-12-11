<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reservations', function (Blueprint $table) {

            // Montant de l'acompte fixé par le responsable
            $table->decimal('deposit_amount', 10, 2)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('reservations', function (Blueprint $table) {

            // Supprimer la colonne de l'acompte en cas d'annulation de la migration
            $table->dropColumn('deposit_amount');
        });
    }
};
