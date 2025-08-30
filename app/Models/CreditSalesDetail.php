<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CreditSalesDetail extends Model
{   

    public function merchant()
    {
        return $this->belongsTo(Merchant::class, 'merchant_id'); // Make sure this references the correct model
    }


    protected $fillable = [
        'merchant_id',
        'credit_sales_id',
        'product_code',
        'barcode',
        'product_name',
        'product_quantity',
        'product_uom',
        'cost_price',
        'selling_price',
        'discount',
        'voucher',
        'total_price',
        'item_tax',
        'credit_transaction_date_time',
    ];
}
