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
        Schema::create('stock_activities', function (Blueprint $table) {
            $table->id(); // Primary Key
            $table->unsignedBigInteger('merchant_id'); // To associate with the logged-in merchant
            $table->unsignedBigInteger('stock_entry_id'); // To associate with the stock entry
            $table->string('action'); // e.g., 'added', 'adjusted'
            $table->integer('quantity');  // The quantity adjusted or added
            $table->decimal('unit_cost', 10, 2);  // The unit cost
            $table->timestamps();

            // Add foreign key constraints
            $table->foreign('merchant_id')->references('id')->on('merchants')->onDelete('cascade');
            $table->foreign('stock_entry_id')->references('id')->on('stock_entries')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock-activities');
    }
};
