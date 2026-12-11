
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('paiements', function (Blueprint $table) {
            // État de la restitution de la caution
            $table->string('refund_status')->nullable();

            // Montant effectivement restitué au client
            $table->decimal('refunded_amount', 10, 2)->default(0);

            // Date de restitution
            $table->timestamp('refunded_at')->nullable();

            // Motif si la caution est retenue en partie ou totalement
            $table->text('refund_note')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('paiements', function (Blueprint $table) {
            $table->dropColumn([
                'refund_status',
                'refunded_amount',
                'refunded_at',
                'refund_note',
            ]);
        });
    }
};

