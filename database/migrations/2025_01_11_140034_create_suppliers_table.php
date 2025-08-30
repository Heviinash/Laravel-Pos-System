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
        Schema::create('suppliers', function (Blueprint $table) {
            $table->id(); // Primary Key
            $table->unsignedBigInteger('merchant_id'); // Foreign Key
            $table->string('supp_id')->nullable(); // Add nullable or unique if needed
            $table->string('supp_code');
            $table->string('supp_name');
            $table->text('supp_address');
            $table->string('supp_contactperson1')->nullable();
            $table->string('supp_tel1')->nullable();
            $table->string('supp_fax1')->nullable();
            $table->string('supp_hp1')->nullable();
            $table->string('supp_email1')->nullable();
            $table->string('supp_contactperson2')->nullable();
            $table->string('supp_tel2')->nullable();
            $table->string('supp_fax2')->nullable();
            $table->string('supp_hp2')->nullable();
            $table->string('supp_email2')->nullable();
            $table->text('supp_remarks')->nullable();
            $table->timestamps();

            // Foreign key constraint
            $table->foreign('merchant_id')->references('id')->on('merchants')->onDelete('cascade');
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('suppliers');
    }
};
