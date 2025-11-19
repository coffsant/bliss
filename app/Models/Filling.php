<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Filling extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'category',
        'description',
        'composition',
        'ingredients_info',
        'price',
        'image',
        'features',
        'allergens',
        'calories_per_100g',
        'is_active',
        'sort_order'
    ];

    protected $casts = [
        'features' => 'array',
        'allergens' => 'array',
        'is_active' => 'boolean',
        'price' => 'decimal:2'
    ];
}
