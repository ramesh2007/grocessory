<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'category',
        'price',
        'unit',
        'image_url',
        'keywords',
    ];

    protected $casts = [
        'price' => 'decimal:2',
    ];
}
