<?php

namespace App\Models;
use App\Models\Product;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    //
      protected $fillable = [
        'name',
        'slug', 
        'image',
        'status',   
         'parent_id'
    ];

    public function products()
{
    return $this->hasMany(Product::class);
}

    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    public function scopeMain($query)
    {
        return $query->whereNull('parent_id');
    }
    
    public function scopeSub($query)
    {
        return $query->whereNotNull('parent_id');
    }

}
