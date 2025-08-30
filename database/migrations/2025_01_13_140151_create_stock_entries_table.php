<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('stock_entries', function (Blueprint $table) {
            $table->id(); // Primary Key
            $table->unsignedBigInteger('merchant_id'); // Foreign Key
            $table->string('delivery_order_number');
            $table->string('invoice_number');
            $table->string('purchase_order_number');
            $table->text('remarks')->nullable();
            $table->unsignedBigInteger('supplier_id'); // Foreign Key
            $table->string('barcode');
            $table->string('description');
            $table->integer('quantity');
            $table->decimal('unit_cost', 10, 2);
            $table->decimal('item_sub_total', 10, 2);
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('merchant_id')->references('id')->on('merchants')->onDelete('cascade'); 
            $table->foreign('supplier_id')->references('id')->on('suppliers')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_entries');
    }
};
