<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'full_description',
        'price',
        'weight',
        'weight_unit',
        'servings',
        'ingredients',
        'nutrition_info',
        'image',
        'gallery_images',
        'is_ingredients_visible',
        'is_active',
        'sort_order',
        'view_count'
    ];

    protected $casts = [
        'gallery_images' => 'array',
        'is_active' => 'boolean',
        'is_ingredients_visible' => 'boolean',
        'price' => 'decimal:2'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
