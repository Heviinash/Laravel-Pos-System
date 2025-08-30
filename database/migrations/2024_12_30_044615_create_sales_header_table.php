<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSalesHeaderTable extends Migration
{
    public function up()
    {
        Schema::create('sales_header', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('merchant_id');
            $table->string('sales_id');
            $table->dateTime('transaction_date_time');
            $table->string('customer_name')->nullable();
            $table->string('sales_cheque_no')->nullable();
            $table->string('sales_cheque_bank')->nullable();
            $table->string('sales_card_type')->nullable();
            $table->string('sales_card_no')->nullable();
            $table->decimal('grand_total', 15, 2)->default(0);
            $table->decimal('total_amount', 15, 2)->default(0);
            $table->decimal('gst', 15, 2)->default(0);
            $table->decimal('cash_amount', 15, 2)->default(0);
            $table->decimal('cheque_amount', 15, 2)->default(0);
            $table->decimal('card_amount', 15, 2)->default(0);
            $table->timestamps();

            // Foreign key constraint for merchant_id
            $table->foreign('merchant_id')->references('id')->on('merchants')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('sales_header');
    }
}
