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
        Schema::create('quote_details', function (Blueprint $table) {
            $table->id(); // Auto-increment primary key
            $table->timestamps(); // Created at and updated at timestamps
            $table->string('quote_id'); // Foreign key or identifier for the quote
            $table->string('quote_product_code')->nullable(); // Product code (nullable)
            $table->string('quote_barcode')->nullable(); // Product barcode (nullable)
            $table->integer('quote_quantity'); // Quantity of product
            $table->string('quote_uom')->nullable(); // Unit of measure (nullable)
            $table->decimal('quote_selling_price', 10, 2)->default(0.00); // Selling price
            $table->decimal('quote_cost_price', 10, 2)->default(0.00); // Cost price
            $table->decimal('quote_discount', 5, 2)->default(0.00); // Discount percentage
            $table->decimal('quote_total_price', 10, 2)->default(0.00); // Total price after discount
            $table->text('quote_subdetail_disp')->nullable(); // Additional details (nullable)
            $table->decimal('quote_tendered', 10, 2)->default(0.00); // Tendered amount
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quote_details');
    }
};
