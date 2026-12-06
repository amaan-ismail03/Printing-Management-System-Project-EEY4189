<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Submitted order with overall order, delivery, and payment states
class Order extends Model
{
    protected $fillable = [
        'user_id', 
        'total_price', 
        'status', 
        'delivery_status',
        'payment_status'
    ];

    // Customer who placed the order
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Individual line items in this order (products, quantities, custom options, and print files)
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
