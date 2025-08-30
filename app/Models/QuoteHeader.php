<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuoteHeader extends Model
{
    use HasFactory;

    // Define the table name (optional if it matches the model name in snake_case)
    protected $table = 'quote_headers';

    // Specify the fillable attributes for mass assignment
    protected $fillable = [
        'quote_id',
        'merchant_id',
        'quote_version',
        'quote_cust_code',
        'quote_cust_name',
        'quote_cust_address',
        'quote_date',
        'quote_total_amount',
        'quote_total_gst',
        'quote_total_amount_disp',
        'quote_valid_days',
        'quote_title',
        'quote_header_text',
        'quote_footer_text',
        'quote_grand_total',
        'quote_status',
    ];




}
