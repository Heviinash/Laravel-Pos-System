<?php

// app/Models/StockActivity.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockActivity extends Model
{
    use HasFactory;

    protected $fillable = [
        'merchant_id',
        'stock_entry_id',
        'action',
        'quantity',
        'unit_cost'
    ];


    public function stockEntry()
    {
        return $this->belongsTo(StockEntry::class);
    }
}
