<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Printable product in the catalogue along with price and stock thresholds
class Product extends Model
{
    protected $fillable = [
        'name', 
        'slug', 
        'base_price', 
        'stock_quantity',
        'low_stock_threshold'
    ];

    public function carts()
    {
        return $this->hasMany(Cart::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    // Determine stock state: out_of_stock (0), low_stock (<=threshold), in_stock
    public function stockStatus(): string
    {
        if ($this->stock_quantity <= 0) {
            return 'out_of_stock';
        }

        if ($this->stock_quantity <= $this->low_stock_threshold) {
            return 'low_stock';
        }

        return 'in_stock';
    }

    // Readable label corresponding to stock status
    public function stockStatusLabel(): string
    {
        return match ($this->stockStatus()) {
            'out_of_stock' => 'Out of Stock',
            'low_stock' => 'Low Stock',
            default => 'In Stock',
        };
    }
}
