<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prodect extends Model
{
    use HasFactory;

    public const ORDER_BY_OPTIONS = [
        'newest'=>['column'=>'created_at','order'=>'desc'],
        'oldest'=>['column'=>'created_at','order'=>'asc'],
        'price_low'=>['column'=>'regular_price','order'=>'asc'],
        'price_high'=>['column'=>'regular_price','order'=>'desc'],
    ];

    public function images()
    {
        return $this->hasMany(Image::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }
}
