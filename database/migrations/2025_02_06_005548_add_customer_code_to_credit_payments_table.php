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
        Schema::table('credit_payments', function (Blueprint $table) {
            $table->string('customer_code')->nullable()->after('credit_sales_id'); // Allow NULL values
        });
    }

    public function down()
    {
        Schema::table('credit_payments', function (Blueprint $table) {
            $table->dropColumn('customer_code');
        });
    }

};
