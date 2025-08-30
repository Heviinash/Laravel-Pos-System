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
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('customer_code');  // CUS-000001 format
            $table->string('external_customer_code')->nullable();
            $table->string('ic_comp_reg_no');
            $table->string('customer_name');
            $table->text('address');
            $table->enum('payment_term', ['Cash On Delivery', 'By Terms']);
            $table->date('birthdate');
            $table->string('contact_person1_name')->nullable();
            $table->string('contact_person1_tel_no')->nullable();
            $table->string('contact_person1_fax')->nullable();
            $table->string('contact_person1_hp')->nullable();
            $table->string('contact_person1_email')->nullable();
            $table->string('contact_person2_name')->nullable();
            $table->string('contact_person2_tel_no')->nullable();
            $table->string('contact_person2_fax')->nullable();
            $table->string('contact_person2_hp')->nullable();
            $table->string('contact_person2_email')->nullable();
            $table->boolean('active')->default(true);
            $table->boolean('corporate')->default(false);
            $table->boolean('cash')->default(false);
            $table->boolean('term')->default(false);
            $table->decimal('credit_limit', 10, 2)->nullable();
            $table->text('remarks')->nullable();
            $table->enum('customer_group', ['Regular', 'VIP', 'Wholesale Customer']);
            $table->integer('points_earned')->default(0);
            $table->integer('points_redeemed')->default(0);
            $table->integer('points_available')->default(0);
            $table->unsignedBigInteger('merchant_id');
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
        Schema::dropIfExists('customers');
    }
};
