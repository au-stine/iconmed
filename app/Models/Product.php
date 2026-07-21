<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'category',
        'description',
        'price_personal',  // 👈 Make sure this is here!
        'price_retailer',  // 👈 Make sure this is here!
        'price_hospital',  // 👈 Make sure this is here!
        'stock',
        'image',
        'is_active',
    ];
}