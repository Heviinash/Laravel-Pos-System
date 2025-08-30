<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    use HasFactory;

    protected $fillable = [
        'merchant_id', 'brand_code', 'brand_name',
    ];

    public function merchant()
    {
        return $this->belongsTo(Merchant::class);
    }
}
