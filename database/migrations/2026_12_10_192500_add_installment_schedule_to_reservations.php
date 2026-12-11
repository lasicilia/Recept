<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('salles', function (Blueprint $table) {
            $table->unsignedSmallInteger('installment_count')->default(1)->after('price');
        });

        Schema::table('reservations', function (Blueprint $table) {
            $table->decimal('rental_amount', 10, 2)->nullable()->after('deposit_amount');
            $table->unsignedSmallInteger('installment_count')->nullable()->after('rental_amount');
        });

        Schema::table('paiements', function (Blueprint $table) {
            $table->unsignedSmallInteger('installment_number')->nullable()->after('payment_type');
            $table->index(['reservation_id', 'payment_type', 'installment_number']);
        });
    }

    public function down(): void
    {
        Schema::table('paiements', function (Blueprint $table) {
            $table->dropIndex(['reservation_id', 'payment_type', 'installment_number']);
            $table->dropColumn('installment_number');
        });

        Schema::table('reservations', function (Blueprint $table) {
            $table->dropColumn(['rental_amount', 'installment_count']);
        });

        Schema::table('salles', function (Blueprint $table) {
            $table->dropColumn('installment_count');
        });
    }
};
