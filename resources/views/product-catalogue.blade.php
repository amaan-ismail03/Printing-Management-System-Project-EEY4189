<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Product-catalogue</title>
    <link rel="stylesheet" href="css/product.css">
</head>
<body>

    <header class="main-header">
        <div>
            <a href="/home">
                <img src="photos/logo.png" alt="MP Zone Printers" class="logo-img">
            </a>
        </div>
        
        <nav class="navbar">
            <ul>
                <li><a href="/home">Home</a></li>
                <li><a href="/home#our-services">Our Services</a></li>
                <li><a href="/home#about-section">About Us</a></li>
                <li><a href="/home#contact-section">Contact Us</a></li>
                <li><a href="/product-catalogue" class="active">Catalogue</a></li>
                <li><a href="{{ route('cart.index') }}">Cart</a></li>
            </ul>
        </nav>

        <div class="header-actions">
            <div class="user-profile">
                <a href="/my_profile" class="userprofile">
                <img src="photos/profile-user.png" alt="User Avatar">  <!-- this is the navigation bar changes -->
                </a>
            </div>
        </div>
    </header>

    <main class="container">
        <h1 class="page-title">Product Catalogue</h1>

        <section class="product-grid">
            <a href="/tshirt(men)" class="product-card">
                <h2 class="product-name">Men's T-shirt</h2>
                <div class="image-wrapper">
                    <img src="photos/menT.png" alt="Men's T-shirt">
                </div>
            </a>

            <a href="/tshirt(women)" class="product-card">
                <h2 class="product-name">Women's T-shirt</h2>
                <div class="image-wrapper">
                    <img src="photos/womenT.jpg" alt="Women's T-shirt">
                </div>
            </a>

            <a href="/mug" class="product-card">
                <h2 class="product-name">Mug</h2>
                <div class="image-wrapper">
                    <img src="photos/mug.png" alt="Mug">
                </div>
            </a>

            <a href="/sticker" class="product-card">
                <h2 class="product-name">Stickers</h2>
                <div class="image-wrapper">
                    <img src="photos/stikers.png" alt="Stickers">
                </div>
            </a>

            <a href="/photo" class="product-card">
                <h2 class="product-name">Photos</h2>
                <div class="image-wrapper">
                    <img src="photos/photos.png" alt="Photos">
                </div>
            </a>

            <a href="/business-card" class="product-card">
                <h2 class="product-name">Business Card</h2>
                <div class="image-wrapper">
                    <img src="photos/bc.png" alt="Business Card">
                </div>
            </a>

            <a href="/document" class="product-card">
                <h2 class="product-name">Document</h2>
                <div class="image-wrapper">
                    <img src="photos/doc.png" alt="Document">
                </div>
            </a>
        </section>
    </main>

</body>
</html>