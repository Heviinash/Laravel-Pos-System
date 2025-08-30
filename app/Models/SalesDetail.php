<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalesDetail extends Model
{   

    protected $table = 'sales_detail';  // Specify the correct table name

    public function merchant()
    {
        return $this->belongsTo(Merchant::class, 'merchant_id'); // Make sure this references the correct model
    }

    protected $fillable = [
        'merchant_id', 'sales_id', 'product_code', 'barcode', 'product_name',
        'product_quantity', 'product_uom', 'cost_price', 'selling_price',
        'discount', 'voucher', 'total_price', 'item_tax', 'transaction_date_time',
    ];
}
