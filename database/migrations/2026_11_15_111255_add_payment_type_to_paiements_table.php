<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('paiements', function (Blueprint $table) {

            // Type de versement : acompte, solde ou caution
            $table->string('payment_type')->default('deposit');
        });
    }

    public function down(): void
    {
        Schema::table('paiements', function (Blueprint $table) {

            // Supprimer le type de versement
            $table->dropColumn('payment_type');
        });
    }
};