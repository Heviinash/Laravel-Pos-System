<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bank extends Model
{
    use HasFactory;

    protected $fillable = [
        'merchant_id', 'bank_name', 'bank_account_number', 'bank_branch',
    ];

    // Define the relationship with the Merchant
    public function merchant()
    {
        return $this->belongsTo(Merchant::class);
    }
}


