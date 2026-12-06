<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

// Manages adding customized print items, viewing the cart, and removing cart items for the authenticated user
class CartController extends Controller
{
    public function store(Request $request)
    {
        // Validate product, quantity, and print file
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'file' => 'required|file|mimes:jpg,jpeg,png,pdf|max:10240', // max 10MB
        ], [
            'product_id.required' => 'Product selection is missing.',
            'quantity.required' => 'Please enter a quantity.',
            'quantity.min' => 'Quantity must be at least 1.',
            'file.required' => 'Please upload a design or print file before adding to cart.',
            'file.mimes' => 'Only JPG, JPEG, PNG, or PDF files are allowed.',
            'file.max' => 'File size must not exceed 10 MB.',
        ]);

        $product = Product::findOrFail($request->product_id);

        if ($product->stock_quantity <= 0) {
            return redirect()->back()->with('error', 'This item is currently out of stock.');
        }

        if ($request->quantity > $product->stock_quantity) {
            return redirect()->back()->with('error', "Only {$product->stock_quantity} unit(s) available in stock.");
        }

        // Store uploaded design file in public storage folder
        $filePath = $request->file('file')->store('uploads/' . Auth::id(), 'public');

        // Capture additional product-specific customization fields as JSON
        $options = $request->except(['_token', 'product_id', 'quantity', 'file']);

        // Calculate total from base_price and requested quantity
        $product = Product::findOrFail($request->product_id);
        $price = $product->base_price * $request->quantity;

        // Save to cart for the current user
        Cart::create([
            'user_id' => Auth::id(),
            'product_id' => $product->id,
            'quantity' => $request->quantity,
            'options' => $options,
            'file_path' => $filePath,
            'price' => $price,
        ]);

        return redirect()->route('cart.index')->with('success', 'Item added to cart!');
    }

    public function index()
    {
        // Get all cart items for the logged-in user with product details
        $cartItems = Cart::with('product')
            ->where('user_id', auth()->id())
            ->get();

        return view('cart.index', compact('cartItems'));
    }

    // Delete a cart item only if it belongs to the authenticated user
    public function remove($id)
    {
        $cartItem = Cart::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();
        $cartItem->delete();

        return redirect()->back()->with('success', 'Item removed from cart.');
    }
}
