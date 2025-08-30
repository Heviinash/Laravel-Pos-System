<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class ReceiptConfiguration extends Model
{
    use HasFactory;

    protected $fillable = ['merchant_id', 'paper_size', 'font_size', 'terms_conditions'];
}