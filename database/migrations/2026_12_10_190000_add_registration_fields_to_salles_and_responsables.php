<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('salles', function (Blueprint $table) {
            $table->string('gamme')->default('standard')->after('categorie_id');
            $table->string('status')->default('approved')->after('gamme');
            $table->json('images')->nullable()->after('image');
        });

        Schema::table('responsables', function (Blueprint $table) {
            $table->string('phone', 20)->nullable()->after('email');
            $table->string('status')->default('approved')->after('phone');
        });
    }

    public function down(): void
    {
        Schema::table('salles', function (Blueprint $table) {
            $table->dropColumn(['gamme', 'status', 'images']);
        });

        Schema::table('responsables', function (Blueprint $table) {
            $table->dropColumn(['phone', 'status']);
        });
    }
};
