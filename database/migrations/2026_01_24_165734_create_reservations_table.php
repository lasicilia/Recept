<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        // Les colonnes start_date et end_date existent déjà.
    }

    public function down(): void
    {
        // Ne pas supprimer les colonnes existantes.
    }
};