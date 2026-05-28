<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Car extends Model
{
    use HasFactory;

    protected $fillable = [
        'brand_id',
        'model',
        'slug',
        'year',
        'price',
        'promo_price',
        'condition',
        'mileage',
        'fuel_type',
        'transmission',
        'power',
        'description',
        'features',
        'specs',
        'main_image',
        'images',
        'is_featured',
        'stock_count',
    ];

    protected $casts = [
        'features' => 'array',
        'specs' => 'array',
        'images' => 'array',
        'is_featured' => 'boolean',
        'price' => 'decimal:2',
        'promo_price' => 'decimal:2',
    ];

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class)->where('is_approved', true);
    }

    public function allReviews()
    {
        return $this->hasMany(Review::class);
    }

    public function contactRequests()
    {
        return $this->hasMany(ContactRequest::class);
    }

    public function getActivePriceAttribute()
    {
        return $this->promo_price ? $this->promo_price : $this->price;
    }
}
