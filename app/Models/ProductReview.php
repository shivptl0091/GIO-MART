<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Product;
use App\Models\User;

class ProductReview extends Model
{
    protected $fillable = [
        'product_id',
        'user_id',   
        'rating',
        'review'
    ];

    // 🔗 Product relation
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // 👤 User relation (IMPORTANT)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}