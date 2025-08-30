<?php

// app/Models/Subcategory.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subcategory extends Model
{
    use HasFactory;

    protected $fillable = ['merchant_id', 'category_id', 'sub_code', 'sub_name', 'sub_runningno'];

    // The table associated with the model (optional if Laravel auto-detects it)
    protected $table = 'subcategories';

    // Define the relationship with Category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    

}

