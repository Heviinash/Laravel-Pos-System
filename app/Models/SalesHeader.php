<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalesHeader extends Model
{   
    protected $table = 'sales_header';  // Specify the correct table name

    public function merchant()
    {
        return $this->belongsTo(Merchant::class, 'merchant_id'); // Make sure this references the correct model
    }

    protected $fillable = [
        'merchant_id', 'sales_id', 'transaction_date_time', 'customer_name',
        'sales_cheque_no', 'sales_cheque_bank', 'sales_card_type', 'sales_card_no',
        'grand_total', 'total_amount', 'gst', 'cash_amount', 'cheque_amount', 'card_amount',
    ];




}   
