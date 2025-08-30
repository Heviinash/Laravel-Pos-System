<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CreditPayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'credit_payment_id',
        'merchant_id',
        'credit_sales_id',
        'customer_name',
        'customer_code',
        'payment_amount',
        'payment_date',
        'remarks',
        'cash_amount',
        'cheque_amount',
        'cheque_no',
        'cheque_bank_acc',
        'card_amount',
        'card_no',
        'card_type',
    ];
}
