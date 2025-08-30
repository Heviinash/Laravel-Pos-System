<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockEntry extends Model
{
    use HasFactory;

    // Specify the table name if it's not the default (stock_entries)
    protected $table = 'stock_entries';

    // Define which fields can be mass-assigned (whitelist)
    protected $fillable = [
        'delivery_order_number',
        'invoice_number',
        'purchase_order_number',
        'remarks',
        'supplier_id',
        'barcode',
        'description',
        'quantity',
        'unit_cost',
        'item_sub_total',
        'merchant_id'
    ];

    // Define relationships with Supplier, Product, and Merchant models

    // Relation with the Supplier model
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    // Relation with the Product model
    public function product()
    {
        return $this->belongsTo(Product::class, 'barcode', 'barcode'); // Assuming 'barcode' is the foreign key
    }

    // Relation with the Merchant model (logged-in user)
    public function merchant()
    {
        return $this->belongsTo(Merchant::class);
    }


}

