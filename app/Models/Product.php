<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'merchant_id',
        'category_id',
        'subcategory_id',
        'brand_id',
        'product_code',
        'short_name',
        'description',
        'status',
        'markup',
        'cost_code',
        'cost_price',
        'selling_price',
        'uom',
        'barcode',
        'expiration_date',
        'GST', // New column
        'Max_Level_Qty', // New column
        'Min_Level_Qty', // New column
        'Reorder_Level_Qty', // New column
        'Old_Product_Code', // New column
        'Min_Selling_Price', // New column
        'Min_Selling_Price_Code', // New column
        'Normal_Selling_Price', // New column
        'Normal_Selling_Price_Code', // New column
        'Discount_Code', // New column
        'Warranty', // New column
        'Accessories', // New column
        'Dormant', // New column
        'MarketPrice', // New column
        'Bal_Qty_Check', // New column
        'Batch_Managed', // New column
        'Serialized', // New column
        'Menu_Item', // New column
        'Nett_Item', // New column
        'Non_Stock_Item', // New column
        'Project_Price', // New column
        'Project_Commision', // New column
        'Distributor_Price', // New column
        'Distributor_Commision' // New column



    ];

    // Relationships
    public function merchant()
    {
        return $this->belongsTo(Merchant::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function subcategory()
    {
        return $this->belongsTo(Subcategory::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }
}
