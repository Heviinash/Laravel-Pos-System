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
        Schema::table('products', function (Blueprint $table) {

             // Add GST column if it doesn't already exist
        if (!Schema::hasColumn('products', 'GST')) {
            $table->decimal('GST', 10, 2)->nullable();
        }

        // Add Max_Level_Qty column if it doesn't already exist
        if (!Schema::hasColumn('products', 'Max_Level_Qty')) {
            $table->integer('Max_Level_Qty')->nullable();
        }

        // Add Min_Level_Qty column if it doesn't already exist
        if (!Schema::hasColumn('products', 'Min_Level_Qty')) {
            $table->integer('Min_Level_Qty')->nullable();
        }

        // Add Reorder_Level_Qty column if it doesn't already exist
        if (!Schema::hasColumn('products', 'Reorder_Level_Qty')) {
            $table->integer('Reorder_Level_Qty')->nullable();
        }

        // Add Old_Product_Code column if it doesn't already exist
        if (!Schema::hasColumn('products', 'Old_Product_Code')) {
            $table->string('Old_Product_Code')->nullable();
        }

        // Add Min_Selling_Price column if it doesn't already exist
        if (!Schema::hasColumn('products', 'Min_Selling_Price')) {
            $table->decimal('Min_Selling_Price', 10, 2)->nullable();
        }

        // Add Min_Selling_Price_Code column if it doesn't already exist
        if (!Schema::hasColumn('products', 'Min_Selling_Price_Code')) {
            $table->string('Min_Selling_Price_Code')->nullable();
        }

        // Add Normal_Selling_Price column if it doesn't already exist
        if (!Schema::hasColumn('products', 'Normal_Selling_Price')) {
            $table->decimal('Normal_Selling_Price', 10, 2)->nullable();
        }

        // Add Normal_Selling_Price_Code column if it doesn't already exist
        if (!Schema::hasColumn('products', 'Normal_Selling_Price_Code')) {
            $table->string('Normal_Selling_Price_Code')->nullable();
        }

        // Add Discount_Code column if it doesn't already exist
        if (!Schema::hasColumn('products', 'Discount_Code')) {
            $table->string('Discount_Code')->nullable();
        }

        // Add Warranty column if it doesn't already exist
        if (!Schema::hasColumn('products', 'Warranty')) {
            $table->string('Warranty')->nullable();
        }

        // Add Accessories column if it doesn't already exist
        if (!Schema::hasColumn('products', 'Accessories')) {
            $table->string('Accessories')->nullable();
        }

        // Add Dormant column if it doesn't already exist
        if (!Schema::hasColumn('products', 'Dormant')) {
            $table->boolean('Dormant')->default(false);
        }

        // Add MarketPrice column if it doesn't already exist
        if (!Schema::hasColumn('products', 'MarketPrice')) {
            $table->decimal('MarketPrice', 10, 2)->nullable();
        }

        // Add Bal_Qty_Check column if it doesn't already exist
        if (!Schema::hasColumn('products', 'Bal_Qty_Check')) {
            $table->integer('Bal_Qty_Check')->nullable();
        }

        // Add Batch_Managed column if it doesn't already exist
        if (!Schema::hasColumn('products', 'Batch_Managed')) {
            $table->boolean('Batch_Managed')->default(false);
        }

        // Add Serialized column if it doesn't already exist
        if (!Schema::hasColumn('products', 'Serialized')) {
            $table->boolean('Serialized')->default(false);
        }

        // Add Menu_Item column if it doesn't already exist
        if (!Schema::hasColumn('products', 'Menu_Item')) {
            $table->boolean('Menu_Item')->default(false);
        }

        // Add Nett_Item column if it doesn't already exist
        if (!Schema::hasColumn('products', 'Nett_Item')) {
            $table->boolean('Nett_Item')->default(false);
        }

        // Add Non_Stock_Item column if it doesn't already exist
        if (!Schema::hasColumn('products', 'Non_Stock_Item')) {
            $table->boolean('Non_Stock_Item')->default(false);
        }

        // Add Project_Price column if it doesn't already exist
        if (!Schema::hasColumn('products', 'Project_Price')) {
            $table->decimal('Project_Price', 10, 2)->nullable();
        }

        // Add Project_Commision column if it doesn't already exist
        if (!Schema::hasColumn('products', 'Project_Commision')) {
            $table->decimal('Project_Commision', 5, 2)->nullable();
        }

        // Add Distributor_Price column if it doesn't already exist
        if (!Schema::hasColumn('products', 'Distributor_Price')) {
            $table->decimal('Distributor_Price', 10, 2)->nullable();
        }

        // Add Distributor_Commision column if it doesn't already exist
        if (!Schema::hasColumn('products', 'Distributor_Commision')) {
            $table->decimal('Distributor_Commision', 5, 2)->nullable();
        }

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            //
        });
    }
};
