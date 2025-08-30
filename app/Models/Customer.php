<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_code',
        'external_customer_code',
        'ic_comp_reg_no',
        'customer_name',
        'address',
        'payment_term',
        'birthdate',
        'contact_person1_name',
        'contact_person1_tel_no',
        'contact_person1_fax',
        'contact_person1_hp',
        'contact_person1_email',
        'contact_person2_name',
        'contact_person2_tel_no',
        'contact_person2_fax',
        'contact_person2_hp',
        'contact_person2_email',
        'active',
        'corporate',
        'cash',
        'term',
        'credit_limit',
        'remarks',
        'customer_group',
        'points_earned',
        'points_redeemed',
        'points_available',
        'merchant_id',
    ];

    public function merchant()
    {
        return $this->belongsTo(Merchant::class);
    }

    // Ensure customer_code is unique per merchant_id
    public static function boot()
    {
        parent::boot();

        static::creating(function ($customer) {
            $merchantId = auth()->id();  // Get the logged-in merchant's ID
            $customer->customer_code = 'CUS-' . str_pad(self::where('merchant_id', $merchantId)->count() + 1, 6, '0', STR_PAD_LEFT);
        });
    }
}

