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
        Schema::table('quote_details', function (Blueprint $table) {
            $table->renameColumn('quote_product_code', 'product_code');
            $table->renameColumn('quote_barcode', 'barcode');
            $table->renameColumn('quote_quantity', 'quantity');
            $table->renameColumn('quote_uom', 'uom');
            $table->renameColumn('quote_selling_price', 'selling_price');
            $table->renameColumn('quote_cost_price', 'cost_price');
            $table->renameColumn('quote_discount', 'discount');
            $table->renameColumn('quote_total_price', 'total_price');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('quote_details', function (Blueprint $table) {
            $table->renameColumn('product_code', 'quote_product_code');
            $table->renameColumn('barcode', 'quote_barcode');
            $table->renameColumn('quantity', 'quote_quantity');
            $table->renameColumn('uom', 'quote_uom');
            $table->renameColumn('selling_price', 'quote_selling_price');
            $table->renameColumn('cost_price', 'quote_cost_price');
            $table->renameColumn('discount', 'quote_discount');
            $table->renameColumn('total_price', 'quote_total_price');
        });
    }
};

