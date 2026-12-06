<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

// Handles administrative order management, print file downloads, sales/user reports, inventory and stock/threshold updates, and order cancellations
class AdminController extends Controller
{
    // Load all orders with items, products, and customer details (newest first)
    public function index()
    {
        $orders = Order::with('items.product', 'user')->latest()->get();

        return view('admin.dashboard', compact('orders'));
    }

    // Download a customer's uploaded print design file from public storage
    public function download($id)
    {
        $item = OrderItem::findOrFail($id);

        return Storage::disk('public')->download($item->file_path);
    }

    // Calculate daily/monthly order counts, new users today, andn revenue totals
    public function reports()
    {
        $salesToday = Order::whereDate('created_at', Carbon::today())->where('status', '!=', 'cancelled')->count();

        $newUsersToday = User::whereDate('created_at', Carbon::today())->count();

        $dailyRevenue = Order::whereDate('created_at', Carbon::today())->where('status', '!=', 'cancelled')->sum('total_price');

        $monthlyRevenue = Order::whereMonth('created_at', Carbon::now()->month)->whereYear('created_at', Carbon::now()->year)->where('status', '!=', 'cancelled')->sum('total_price');

        return view('admin.reports', compact(
            'salesToday',
            'newUsersToday',
            'dailyRevenue',
            'monthlyRevenue'
        ));
    }

    // Update order status, delivery status, or payment status from admin dropdowns
    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'sometimes|required|in:pending,processing,completed,cancelled',
            'delivery_status' => 'sometimes|required|in:pending,begun,delivered',
            'payment_status' => 'sometimes|required|in:unpaid,pending_verification,paid,failed',
        ]);

        // Save the old status before updating so stock is only restored once when first cancelled
        $previousStatus = $order->status;
        $order->update($validated);

        // Restore stock only when changing into 'cancelled' from a non-cancelled status
        if ($previousStatus !== 'cancelled' && ($validated['status'] ?? null) === 'cancelled') {
            $this->restoreStockForOrder($order);
        }

        return redirect()->back();
    }

    
    // List all products ordered by ID for inventory management
    public function inventory()
    {
        $products = Product::orderBy('id')->get();

        return view('admin.inventory', compact('products'));
    }

    // Set exact stock or adjust stock, and update low-stock threshold
    public function updateStock(Request $request, Product $product)
    {
        $validated = $request->validate([
            'mode' => ['required', 'in:set,adjust'],
            'quantity' => ['required', 'integer'],
            'low_stock_threshold' => ['nullable', 'integer', 'min:0'],
        ]);

        if ($validated['mode'] === 'set') {
            $newStock = max(0, $validated['quantity']);
        } else {
            $newStock = max(0, $product->stock_quantity + $validated['quantity']);
        }

        $updates = ['stock_quantity' => $newStock];

        if (array_key_exists('low_stock_threshold', $validated) && ! is_null($validated['low_stock_threshold'])) {
            $updates['low_stock_threshold'] = $validated['low_stock_threshold'];
        }

        $product->update($updates);

        return redirect()
            ->route('admin.inventory')
            ->with('success', "Updated stock for {$product->name} ({$newStock} in stock).");
    }

    // Restore ordered quantities back to product stock when an order is cancelled
    protected function restoreStockForOrder(Order $order): void
    {
        $order->loadMissing('items.product');

        foreach ($order->items as $item) {
            if ($item->product) {
                $item->product->increment('stock_quantity', $item->quantity);
            }
        }
    }

    // Allow a cutomer to cancel their own order only before processing/delivery begins
    public function cancelCustomerOrder(Order $order)
    {
        // Ensures the logged-in user owns this order
        abort_unless($order->user_id === auth()->id(), 403);

        $deliveryStatus = $order->delivery_status ?? 'pending';

        if ($order->status !== 'pending' || $deliveryStatus !== 'pending') {
            return redirect()->route('orders.index')->with('error', 'Only pending orders before delivery begins can be cancelled.');
        }

        // Mark order as cancelled and return its item quantities back to product inventory
        $order->update(['status' => 'cancelled']);
        $this->restoreStockForOrder($order);

        return redirect()->route('orders.index')->with('success', "Order #{$order->id} has been cancelled.");
    }

    // Allow an admin to cancel any order that is not already completed, cancelled, or delivered
    public function cancelOrder(Order $order)
    {
        $deliveryStatus = $order->delivery_status ?? 'pending';

        if (in_array($order->status, ['completed', 'cancelled']) || $deliveryStatus === 'delivered') {
            return redirect()->route('admin.dashboard')->with('error', 'Completed, delivered, or already cancelled orders cannot be cancelled.');
        }

        // Mark order as cancelled and return its item quantities back to product inventory
        $order->update(['status' => 'cancelled']);
        $this->restoreStockForOrder($order);

        return redirect()->route('admin.dashboard')->with('success', "Order #{$order->id} has been cancelled.");
    }
}