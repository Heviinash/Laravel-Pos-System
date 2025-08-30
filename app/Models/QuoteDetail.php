<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuoteDetail extends Model
{
    use HasFactory;

    // Define the table name (optional if it matches the model name in snake_case)
    protected $table = 'quote_details';

    // Specify the fillable attributes for mass assignment
    protected $fillable = [
        'quote_id',
        'merchant_id',
        'product_code',
        'barcode',
        'product_quantity',
        'product_name',
        'uom',
        'selling_price',
        'cost_price',
        'discount',
        'total_price',
        'quote_subdetail_disp',
        'quote_tendered',
    ];


}
