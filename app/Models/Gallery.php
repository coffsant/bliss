<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    use HasFactory;

    protected $table = 'gallery';

    protected $fillable = [
        'title',
        'description',
        'image_path',
        'image_thumbnail',
        'category',
        'tags',
        'product_id',
        'custom_product_id',
        'is_featured',
        'sort_order',
        'is_active'
    ];

    protected $casts = [
        'tags' => 'array',
        'is_featured' => 'boolean',
        'is_active' => 'boolean'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function customProduct()
    {
        return $this->belongsTo(CustomProduct::class);
    }
}
