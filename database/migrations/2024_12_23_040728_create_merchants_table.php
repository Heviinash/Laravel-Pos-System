<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMerchantsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('merchants', function (Blueprint $table) {
            $table->id(); // Auto-incrementing primary key
            $table->string('name', 100); // Merchant's name
            $table->string('email')->unique(); // Unique email for login
            $table->string('password'); // Hashed password
            $table->string('phone_number', 20)->nullable(); // Optional phone number
            $table->string('address')->nullable(); // Optional address
            $table->boolean('is_active')->default(true); // Merchant active status
            $table->timestamp('email_verified_at')->nullable(); // Email verification time
            $table->rememberToken(); // Remember token for authentication
            $table->timestamps(); // Created and updated timestamps
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('merchants');
    }
}

