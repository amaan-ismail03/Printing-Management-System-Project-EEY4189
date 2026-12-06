<?php

// use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\NavController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Landing Page
Route::get('/', function () {
    return view('welcome');
});

// User authentication, registration, and profile management
Route::post('/register', [UserController::class, 'register']);
Route::post('/logout', [UserController::class, 'logout']);
Route::post('/login', [UserController::class, 'login']);
Route::get('/edit-profile', [UserController::class, 'edit']);
Route::put('/edit-profile', [UserController::class,'update']);

// Genenral navigation routes (profile, home/login, registration)
Route::get('/my_profile', [NavController::class, 'NavProfile']);
Route::get('/home', [NavController::class, 'NavHome']);
Route::get('/register', [NavController::class, 'NavRegister']);

// Product catalogue and individual customization pages
Route::get('/product-catalogue', [NavController::class, 'NavCatalogue']);
Route::get('/tshirt(men)', [NavController::class, 'NavtshirtM']);
Route::get('/tshirt(women)', [NavController::class, 'NavtshirtW']);
Route::get('/mug', [NavController::class, 'NavMug']);
Route::get('/sticker', [NavController::class, 'NavSticker']);
Route::get('/photo', [NavController::class, 'NavPhoto']);
Route::get('/business-card', [NavController::class, 'NavBCard']);
Route::get('/document', [NavController::class, 'NavDoc']);

// Shopping cart and checkout routes (authenticated users only)
Route::post('/cart/add', [CartController::class, 'store'])->name('cart.store')->middleware('auth');

Route::get('/cart', [CartController::class, 'index'])->name('cart.index')->middleware('auth');

Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout')->middleware('auth');

Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store')->middleware('auth');

Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove')->middleware('auth');

// Custome order history and order cancellation
Route::get('/orders', function () {
    $orders = auth()->user()->orders()->with('items.product')->latest()->get();
    return view('orders.index', compact('orders'));
})->name('orders.index')->middleware('auth');

Route::patch('/orders/{order}/cancel', [\App\Http\Controllers\AdminController::class, 'cancelCustomerOrder'])
->name('orders.cancel')->middleware('auth');

// Admin dashboard, print file downloads, reporting, order status/cancellation, and invetory
Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard')->middleware(['auth', 'admin']);

Route::get('/admin/download/{id}', [AdminController::class, 'download'])->name('admin.download');

Route::get('/admin/reports', [AdminController::class, 'reports'])->name('admin.reports')->middleware(['auth', 'admin']);

Route::patch('/admin/orders/{order}/status', [AdminController::class, 'updateStatus'])->name('admin.orders.updateStatus')->middleware(['auth','admin']);

Route::patch('/admin/orders/{order}/cancel', [AdminController::class, 'cancelOrder'])->name('admin.orders.cancel')->middleware(['auth', 'admin']);

Route::get('/admin/inventory', [AdminController::class, 'inventory'])->name('admin.inventory')->middleware(['auth', 'admin']);

Route::patch('/admin/inventory/{product}', [AdminController::class, 'updateStock'])->name('admin.inventory.update')->middleware(['auth', 'admin']);