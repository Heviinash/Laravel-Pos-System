<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSalesDetailTable extends Migration
{
    public function up()
    {
        Schema::create('sales_detail', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('merchant_id');
            $table->string('sales_id');
            $table->string('product_code');
            $table->string('barcode');
            $table->string('product_name');
            $table->integer('product_quantity');
            $table->string('product_uom');
            $table->decimal('cost_price', 15, 2);
            $table->decimal('selling_price', 15, 2);
            $table->decimal('discount', 15, 2)->default(0);
            $table->decimal('voucher', 15, 2)->default(0);
            $table->decimal('total_price', 15, 2);
            $table->decimal('item_tax', 15, 2);
            $table->dateTime('transaction_date_time');
            $table->timestamps();

            // Foreign key constraint for merchant_id
            $table->foreign('merchant_id')->references('id')->on('merchants')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('sales_detail');
    }
}
