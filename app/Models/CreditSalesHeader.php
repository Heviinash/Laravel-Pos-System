<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CreditSalesHeader extends Model
{
    public function merchant()
    {
        return $this->belongsTo(Merchant::class, 'merchant_id'); // Make sure this references the correct model
    }

    protected $fillable = [
        'merchant_id',
        'credit_sales_id',
        'credit_transaction_date_time',
        'customer_name',
        'customer_code',
        'sales_cheque_no',
        'sales_cheque_bank',
        'sales_card_type',
        'sales_card_no',
        'grand_total',
        'total_amount',
        'gst',
        'discount',
        'voucher',
        'cash_amount',
        'cheque_amount',
        'card_amount',
        'outstanding_amount',
        'due_date_term',
    ];
}
