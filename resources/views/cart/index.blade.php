<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="css/cart.css">
    <title>Cart</title>
</head>
<body>
    <!-- Navigation Bar -->
    <header class="main-header">
      <div>
        <a href="/home">
          <img src="photos/logo.png" alt="MP Zone Printers" class="logo-img">
        </a>
      </div>

    <!-- navigation bar -->
      <nav class="navbar">
        <ul>
          <li><a href="/home">Home</a></li>
          <li><a href="/home#our-services">Our Services</a></li>
          <li><a href="/home#about-section">About Us</a></li>
          <li><a href="/home#contact-section">Contact Us</a></li>
          <li><a href="/product-catalogue">Catalogue</a></li>
          <li><a href="{{ route('cart.index') }}">Cart</a></li>
        </ul>
      </nav>

      <div class="header-actions">
        <a href="/my_profile">
          <div class="user-profile">
            <img src="photos/profile-user.png" alt="Profile"/>
          </div>
        </a>
      </div>
    </header>
    <!-- Cart Content -->
    <div class="page-wrapper">
        <div class="breadcrumb">
            <a href="/product-catalogue">Product Catalogue</a> / Your Cart
        </div>

        <div class="cart-card">
            <h2 class="cart-title">Your Cart</h2>

            <!-- checks whether the cart is empty-->
            @if($cartItems->isEmpty())
                <div class="empty-cart">
                    <p>Your cart is empty.</p>
                    <a href="/product-catalogue" class="btn-checkout">Browse Catalogue</a>
                </div>
            @else
                <div class="table-container">
                    <table class="cart-table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Quantity</th>
                                <th>Options</th>
                                <th>Uploaded File</th>
                                <th>Price</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>

                            <!-- Loops through every item in the cart collection -->
                            @foreach($cartItems as $item)
                                <tr>

                                    <!-- Displays the product name using its related product record -->
                                    <td><strong>{{ $item->product->name }}</strong></td>

                                    <!-- Displays the quantity selected by the customer -->
                                    <td>{{ $item->quantity }}</td>
                                    <td>

                                        <!-- customization options displayed for the selected item -->
                                        <ul class="options-list">
                                            @foreach($item->options ?? [] as $key => $value)
                                                <li><strong>{{ ucfirst($key) }}:</strong> {{ $value }}</li>
                                            @endforeach
                                        </ul>
                                    </td>
                                    <td>

                                        <!-- Checks whether a file has been uploaded for this item -->
                                        @if($item->file_path)
                                            <a href="{{ asset('storage/' . $item->file_path) }}" target="_blank" class="btn-view-file">View File</a>
                                        @else
                                            <span style="color: #888;">N/A</span>
                                        @endif
                                    </td>

                                    <!-- displays item's price-->
                                    <td><strong>Rs {{ number_format($item->price, 2) }}</strong></td>
                                    <td>
                                        <form action="{{ route('cart.remove', $item->id) }}" method="POST">

                                            <!-- delete option for the cart -->
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-remove">Remove</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="cart-footer">

                    <!-- displays total price of the cart items -->
                    <div class="total-price">
                        Total : Rs {{ number_format($cartItems->sum('price'), 2) }}
                    </div>

                    <!-- navigate to checkout page-->
                    <a href="{{ route('checkout') }}" class="btn-checkout">Proceed to Checkout</a>
                </div>
            @endif
        </div>
    </div>
</body>
</html>