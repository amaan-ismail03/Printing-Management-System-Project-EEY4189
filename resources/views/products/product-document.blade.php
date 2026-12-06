<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="css/productitem.css">
    <title>Document</title>
</head>
<body>

    <!-- shows user's path within the website-->
    <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="/product-catalogue">Catalogue</a>
        <span class="breadcrumb-sep">/</span>
        <span aria-current="page">Document</span>
    </nav>

    <!-- container for image and the selection form -->
    <div class="item-container">
        <img src="photos/doc.png" alt="Document">
        <div class="selection-container">
    <h2>Document</h2>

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
        <input type="hidden" name="product_id" value="6">
        <label>Paper Size: </label>
        <select name="size">
            <option value="A4">A4</option>
            <option value="A5">A5</option>
            <option value="A6">A6</option>
        </select>
        <label>Color: </label>
        <select name="color">
            <option value="BlackandWhite">Black and White</option>
            <option value="Colored">Colored</option>
        </select>
        <label>Print Side: </label>
        <select name="side">
            <option value="single">Single-Sided</option>
            <option value="double">Double-Sided</option>
        </select>
        <label>Binding Method: </label>
        <input type="text" name="binding-method">
        <label>Number of Pages: </label>
        <input type="text" name="pages" placeholder="No. of Pages">
        <label>Quantity: </label>
        <input type="text" name="quantity" placeholder="Qty">
        <label>Upload here: </label>
        <input type="file" name="file" class="file-upload">
        <label>Special Instructions: </label>
        <textarea name="instructions" rows="3" placeholder="Enter special instructions here..."></textarea>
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