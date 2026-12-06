<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <link rel="stylesheet" href="css/checkout.css" />
    <title>Checkout</title>
  </head>
  <body>

    <!-- Main wrapper containing all checkout page content -->
    <div class="page-wrapper">

      <!-- navigation bar -->
      <div class="top-bar">
        <a href="/cart" class="btn-back">&larr; Back to Cart</a>
      </div>

      <div class="checkout-card">
        <h2 class="checkout-title">Checkout</h2>

        <!-- chceks if the cart items empty -->
        @if($cartItems->isEmpty())
        <p>Your cart is empty.</p>
        @else
        <div class="summary-box">
          <div class="summary-row total-row">
            <span>Total :</span>

            <!--display sum of the products of the cart-->
            <strong>Rs {{ number_format($cartItems->sum('price'), 2) }}</strong>
          </div>
        </div>

        <!-- form used to checkout-->
        <form
          action="{{ route('checkout.store') }}"
          method="POST"
          class="checkout-form"
        >
          @csrf
          <button type="submit" class="btn-confirm">Confirm Order</button>
        </form>
        @endif
      </div>
    </div>
  </body>
</html>
