<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'subcategory_id',
        'brand_id',
        'name',
        'slug',
        'description',
        'price',
        'sale_price',
        'image',
        'status'
    ];

    /* ---------------- Relations ---------------- */

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function subcategory()
    {
        return $this->belongsTo(Category::class, 'subcategory_id');
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    public function primaryImage()
    {
        return $this->hasOne(ProductImage::class)->where('is_primary', 1);
    }

    public function reviews()
    {
        return $this->hasMany(ProductReview::class);
    }

    public function stock()
    {
        return $this->hasOne(Stock::class, 'product_id', 'id');
    }

    /* ---------------- Stock Logic ---------------- */

    public function isOutOfStock()
    {
        return ($this->stock?->quantity ?? 0) <= 0;
    }

    public function isInStock()
    {
        return !$this->isOutOfStock();
    }

    public function stockQuantity()
    {
        return $this->stock?->quantity ?? 0;
    }

    /* ─────── SCOPES FOR FILTERING ───────── */

    /**
     * Scope: Only products with stock > 0 (for customer side)
     */
    public function scopeInStock($query)
    {
        return $query->whereHas('stock', function ($q) {
            $q->where('quantity', '>', 0);
        });
    }

    /**
     * Scope: Only products with stock = 0 (for admin/reports)
     */
    public function scopeOutOfStock($query)
    {
        return $query->whereHas('stock', function ($q) {
            $q->where('quantity', '<=', 0);
        })->orWhereDoesntHave('stock');
    }
}