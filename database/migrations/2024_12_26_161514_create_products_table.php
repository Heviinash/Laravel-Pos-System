<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id(); // Primary key
            $table->unsignedBigInteger('merchant_id'); // Foreign key to merchants table
            $table->unsignedBigInteger('category_id'); // Foreign key to categories table
            $table->unsignedBigInteger('subcategory_id'); // Foreign key to subcategories table
            $table->unsignedBigInteger('brand_id'); // Foreign key to brands table
            $table->string('product_code', 20); // Auto-generated Product Code
            $table->string('short_name', 50);
            $table->text('description')->nullable();
            $table->boolean('status')->default(true); // Active/Inactive status
            $table->decimal('markup', 5, 2)->nullable(); // Markup percentage
            $table->string('cost_code', 10)->nullable();
            $table->decimal('cost_price', 10, 2);
            $table->decimal('selling_price', 10, 2);
            $table->string('uom', 50);
            $table->string('barcode', 30)->nullable(); // Optional barcode
            $table->date('expiration_date')->nullable();
            $table->timestamps(); // created_at and updated_at

            // Foreign key constraints
            $table->foreign('merchant_id')->references('id')->on('merchants')->onDelete('cascade');
            $table->foreign('category_id')->references('id')->on('categories')->onDelete('cascade');
            $table->foreign('subcategory_id')->references('id')->on('subcategories')->onDelete('cascade');
            $table->foreign('brand_id')->references('id')->on('brands')->onDelete('cascade');


        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('products');
    }
}
