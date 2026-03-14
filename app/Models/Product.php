<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name',
        'store_id',
        'description',
        'price',
        'image_url',
        'category',
        'stock',
        'featured_type',
        'is_active',
        'sold_count',
    ];

    public function store()
    {
        return $this->belongsTo(Store::class);
    }
}
