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
        Schema::table('credit_payments', function (Blueprint $table) {
            $table->decimal('cash_amount', 10, 2)->nullable()->after('payment_amount');
            $table->decimal('cheque_amount', 10, 2)->nullable()->after('cash_amount');
            $table->string('cheque_no')->nullable()->after('cheque_amount');
            $table->string('cheque_bank_acc')->nullable()->after('cheque_no');
            $table->decimal('card_amount', 10, 2)->nullable()->after('cheque_bank_acc');
            $table->string('card_no')->nullable()->after('card_amount');
            $table->string('card_type')->nullable()->after('card_no');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('credit_payments', function (Blueprint $table) {
            $table->dropColumn([
                'cash_amount',
                'cheque_amount',
                'cheque_no',
                'cheque_bank_acc',
                'card_amount',
                'card_no',
                'card_type',
            ]);
        });
    }
};
