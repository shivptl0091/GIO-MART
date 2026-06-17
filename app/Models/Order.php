<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'full_name',
        'phone',
        'email',
        'address',
        'city',
        'state',
        'pincode',
        'payment_method',
        'payment_status',
        'order_status', 
        'razorpay_payment_id',
        'grand_total',
    ];

    // ─── RELATION: USER ─────────────────────────────
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // ─── RELATION: ORDER ITEMS ─────────────────────
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}