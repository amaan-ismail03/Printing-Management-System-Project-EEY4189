<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

// Display order summary and converts active cart items into a new Order and OrderItem records
class CheckoutController extends Controller
{
    // Load cart items for checkout review
    public function index()
    {
        $cartItems = Cart::with('product')
            ->where('user_id', auth()->id())
            ->get();

        return view('checkout.index', compact('cartItems'));
    }

    // Convert user's cart into a pending order, copy items and clear cart
    public function store(Request $request)
    {
        $cartItems = Cart::where('user_id', auth()->id())->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Your cart is empty.');
        }

        // Verify enough stock is available for every cart item before creating the order
        foreach ($cartItems as $item) {
            if ($item->product && $item->quantity > $item->product->stock_quantity) {
                return redirect()->route('cart.index')
                    ->with('error', "Only {$item->product->stock_quantity} unit(s) available for {$item->product->name}.");
            }
        }

        // Create order
        $order = Order::create([
            'user_id' => auth()->id(),
            'total_price' => $cartItems->sum('price'),
            'status' => 'pending',
        ]);

        // Move each cart item into order_items and deduct ordered quantity from product stock
        foreach ($cartItems as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'options' => $item->options,
                'file_path' => $item->file_path,
                'price' => $item->price,
            ]);

            // Reduce product stock by ordered quantity and prevent negative stock
            if ($item->product) {
                $updatedStock = max(0, $item->product->stock_quantity - $item->quantity);
                $item->product->update(['stock_quantity' => $updatedStock]);
            }
        }

        // Clear user's cart after order creation
        Cart::where('user_id', auth()->id())->delete();

        return redirect()->route('cart.index')
            ->with('success', 'Order placed successfully!');
    }
}
