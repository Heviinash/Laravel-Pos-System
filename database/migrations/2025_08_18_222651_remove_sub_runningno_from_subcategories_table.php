<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('subcategories', function (Blueprint $table) {
            $table->dropColumn('sub_runningno'); // remove the column
        });
    }

    public function down()
    {
        Schema::table('subcategories', function (Blueprint $table) {
            $table->integer('sub_runningno'); // restore column if rollback
        });
    }
};
