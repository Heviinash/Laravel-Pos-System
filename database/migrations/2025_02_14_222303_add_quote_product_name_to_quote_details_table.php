<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddQuoteProductNameToQuoteDetailsTable extends Migration
{
    public function up()
    {
        Schema::table('quote_details', function (Blueprint $table) {
            $table->string('quote_product_name')->nullable(); // Remove "after('product_code')"
        });
    }

    public function down()
    {
        Schema::table('quote_details', function (Blueprint $table) {
            $table->dropColumn('quote_product_name');
        });
    }
}
