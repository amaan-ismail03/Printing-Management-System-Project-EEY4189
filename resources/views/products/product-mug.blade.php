<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="css/productitem.css">
    <title>Mug</title>
</head>
<body>
    <!-- shows user's path within the website-->
    <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="/product-catalogue">Catalogue</a>
        <span class="breadcrumb-sep">/</span>
        <span aria-current="page">Mug</span>
    </nav>

    <!-- container for image and the selection form -->
    <div class="item-container">
        <img src="/photos/mug.png" alt="Mug">
        <div class="selection-container">
            <h2>Mug</h2>

            <!-- check the stock availability -->
            @php
                $isOutOfStock = isset($product) && ($product->stock_quantity <= 0 || $product->stockStatus() === 'out_of_stock');
            @endphp

            <!-- Displays the product's stock status when product data exists -->
            @if($product)
                <p class="stock-status stock-{{ $product->stockStatus() }}">
                    {{ $product->stockStatusLabel() }}
                </p>
            @endif

            <!-- submits the data to cart -->
            <form action="{{ route('cart.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-container">
                    <input type="hidden" name="product_id" value="3">

                    <label for="quantity">Quantity:</label>
                    <input id="quantity" type="text" name="quantity" placeholder="Qty">

                    <label for="color">Color:</label>
                    <select id="color" name="color">
                        <option value="white">White</option>
                        <option value="black">Black</option>
                    </select>

                    <label for="file">Print Design:</label>
                    <input id="file" type="file" name="file" class="file-upload">

                    <label for="instructions">Special Instructions:</label>
                    <textarea id="instructions" name="instructions" rows="3" placeholder="Enter special instructions here..."></textarea>

                    <div class="form-actions">
                        <button class="addToCartBtn" type="submit" @if($isOutOfStock) disabled aria-disabled="true" @endif>

                        <!-- Displays different button text depending on stock -->
                        {{ $isOutOfStock ? 'Out of Stock' : 'Add to Cart' }}
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</body>
</html>