<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DebitNote extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaction_id',
        'transaction_date',
        'supplier_name',
        'amount',
        'remarks',
        'merchant_id'
    ];

    // In DebitNote.php model
    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_name', 'id');
    }

}
