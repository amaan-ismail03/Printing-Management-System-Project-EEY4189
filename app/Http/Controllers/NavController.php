<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

// Handles navigation views for general pages, user profile/registration, product catalogue, individual product customiztion pages
class NavController extends Controller
{
    public function NavProfile() {
        return view('my_profile');
    }

    public function NavHome() {
        return view('home');
    }

    public function NavRegister() {
        return view('register');
    }

    public function NavCatalogue() {
        return view('product-catalogue');
    }

    // Fetch each product's database record to pass stock status to its product page
    public function NavtshirtM() {
        $product = Product::where('slug', 'tshirt-men')->first() ?? Product::find(1);
        return view('products.product-tshirt(Men)', compact('product'));
    }

    public function NavtshirtW() {
        $product = Product::where('slug', 'tshirt-women')->first() ?? Product::find(2);
        return view('products.product-tshirt(Women)', compact('product'));
    }

    public function NavMug() {
        $product = Product::where('slug', 'mug')->first() ?? Product::find(3);
        return view('products.product-mug', compact('product'));
    }

    public function NavSticker() {
        $product = Product::where('slug', 'sticker')->first() ?? Product::find(4);
        return view('products.product-sticker', compact('product'));
    }

    public function NavPhoto() {
        $product = Product::where('slug', 'photo')->first() ?? Product::find(5);
        return view('products.product-photo', compact('product'));
    }

    public function NavBCard() {
        $product = Product::where('slug', 'business-card')->first() ?? Product::find(6);
        return view('products.product-business-card', compact('product'));
    }

    public function NavDoc() {
        $product = Product::where('slug', 'document')->first() ?? Product::find(7);
        return view('products.product-document', compact('product'));
    }
}
