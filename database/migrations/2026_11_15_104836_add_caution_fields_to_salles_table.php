<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('salles', function (Blueprint $table) {

            // Indique si une caution est exigée pour la salle
            $table->boolean('requires_caution')->default(false);

            // Montant de la caution fixé par le responsable
            $table->decimal('caution_amount', 10, 2)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('salles', function (Blueprint $table) {
            $table->dropColumn(['requires_caution', 'caution_amount']);
        });
    }
};
