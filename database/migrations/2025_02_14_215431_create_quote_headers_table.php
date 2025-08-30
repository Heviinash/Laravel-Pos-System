<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateQuoteHeadersTable extends Migration
{
    public function up()
    {
        Schema::create('quote_headers', function (Blueprint $table) {
            $table->id(); // Auto-increment primary key
            $table->string('quote_id'); // Unique quote identifier
            $table->integer('quote_version'); // Version of the quote
            $table->string('quote_cust_code')->nullable(); // Customer code (nullable)
            $table->string('quote_cust_name')->nullable(); // Customer name (nullable)
            $table->text('quote_cust_address')->nullable(); // Customer address (nullable)
            $table->date('quote_date'); // Quote date
            $table->decimal('quote_total_amount', 10, 2)->default(0.00); // Total amount
            $table->decimal('quote_total_gst', 10, 2)->default(0.00); // Total GST
            $table->decimal('quote_total_amount_disp', 10, 2)->default(0.00); // Display total amount
            $table->integer('quote_valid_days'); // Validity of the quote in days
            $table->string('quote_title')->nullable(); // Quote title (nullable)
            $table->text('quote_header_text')->nullable(); // Header text (nullable)
            $table->text('quote_footer_text')->nullable(); // Footer text (nullable)
            $table->decimal('quote_grand_total', 10, 2)->default(0.00); // Grand total amount
            $table->enum('quote_status', ['A', 'C'])->default('A'); // Status: 'A' (Active), 'C' (Closed)
            $table->timestamps(); // Created at and updated at timestamps
        });
    }

    public function down()
    {
        Schema::dropIfExists('quote_headers');
    }
}
