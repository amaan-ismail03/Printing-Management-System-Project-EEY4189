<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Stores details of a purchased product, its customization options, uploaded print file, quantity and price at time of checkout
class OrderItem extends Model
{
    protected $fillable = [
        'order_id', 
        'product_id', 
        'quantity', 
        'options', 
        'file_path', 
        'price'
    ];

    // Casts JSON to an array to display in the blade view
    protected $casts = [
        'options' => 'array',
    ];

    // Parent order record
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    //Referenced product record
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
