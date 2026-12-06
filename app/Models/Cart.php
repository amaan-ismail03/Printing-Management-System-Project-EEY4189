<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Customized print item temporarily kept in a user's shopping cart
class Cart extends Model
{
    protected $fillable = ['user_id', 'product_id', 'quantity', 'options', 'file_path', 'price'];

    // Convert customization fields as JSON (color, size, instructions)
    protected $casts = [
        'options' => 'array',
    ];

    // Owner of the cart item
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Related paroduct catalogue entry
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
