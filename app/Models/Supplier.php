<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use HasFactory;

    protected $fillable = [
        'merchant_id', 'supp_id', 'supp_code', 'supp_name', 'supp_address',
        'supp_contactperson1', 'supp_tel1', 'supp_fax1', 'supp_hp1', 'supp_email1',
        'supp_contactperson2', 'supp_tel2', 'supp_fax2', 'supp_hp2', 'supp_email2',
        'supp_remarks',
    ];

    public function merchant()
    {
        return $this->belongsTo(Merchant::class);
    }
}
