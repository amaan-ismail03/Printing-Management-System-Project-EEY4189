<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="css/style.css">
    <title>Home</title>
</head>
<body>
  @auth
  <header class="main-header">
        <div>
            <a href="/home">
                <img src="photos/logo.png" alt="MP Zone Printers" class="logo-img">
            </a>
        </div>
        
        <nav class="navbar">
            <ul>
                <li><a href="/home" class="active">Home</a></li>
                <li><a href="#our-services">Our Services</a></li>
                <li><a href="#about-section">About Us</a></li>
                <li><a href="#contact-section">Contact Us</a></li>
                <li><a href="/product-catalogue">Catalogue</a></li>
                <li><a href="{{ route('cart.index') }}">Cart</a></li>
            </ul>
        </nav>

        <div class="header-actions">
            <a href="/my_profile">
            <div class="user-profile">
                <img src="photos/profile-user.png" alt="Profile">
            </div>
            </a>
        </div>
    </header>
    
    <div class="bannerimg-container">
    <img src="photos/cover1.jpg" alt="Banner 1" class="bannerimg">
    </div>

    <section id="our-services">
    <main class="container">
        <h2 class="section-title">Our Services</h2>
        <div class="services-grid">

            
            <div class="service-item">
                <a href="/document">
                <img src="photos/home-pp.jpg" alt="Paper Printing" class="imagehover"></a>
                <p>Paper Printing</p>
            </div>
            
            <div class="service-item">
                <a href="/photo">
                <img src="photos/home-gift.jpg" alt="Gift Items" class="imagehover"></a>
                <p>Gift Items</p>
            </div>

            
            <div class="service-item">
                <a href="/business-card">
                <img src="photos/home-bcp.jpg" alt="Business Cards" class="imagehover"></a>
                <p>Business card printing</p>
            </div>
        </div>
        </section>

        <section class="info-bar">
            <div class="info-item">
                <img src="https://cdn-icons-png.flaticon.com/512/2769/2769339.png" alt="Delivery">
                <span>Island Wide Delivery</span>
            </div>
            <div class="info-divider"></div>
            <div class="info-item">
                <img src="https://cdn-icons-png.flaticon.com/512/679/679720.png" alt="Time">
                <span>Delivery On Time</span>
            </div>
            <div class="info-divider"></div>
            <div class="info-item">
                <img src="photos/Quality print.jpg" alt="Quality">
                <span>Quality Prints</span>
            </div>
            <div class="info-divider"></div>
            <div class="info-item">
                <img src="https://cdn-icons-png.flaticon.com/512/950/950299.png" alt="Support">
                <span>24 hr Customer Service</span>
            </div>
        </section>
    </main>


    <section class="about-section" id="about-section">
        <div class="about-container">
            <div class="about-image">
                <img src="photos/HomeAboutus.jpg" alt="Printing Shop Worker">
            </div>
            <div class="about-text">
                <h2>About Us</h2>
                <p>MP Zone Printing, established in 2021, is a trusted printing shop located in Anuradhapura, Sri Lanka. Specializing in high-quality paper printing, gift item printing, and business card printing, the shop provides reliable and affordable services to meet personal and professional needs. MP Zone Printing is committed to delivering creative, precise, and customer-focused printing solutions.</p>
            </div>
        </div>
    </section>

    <section class="contact-section" id="contact-section">
        <div class="contact-container">
            <div class="contact-left">
                <h2 class="contact-title">Contact Us</h2>
                <p class="contact-subtitle">Let us help you with all of your printing solutions</p>
                <div class="info-row">
                    <img src="photos/location- contact section.png" alt="Location" class="info-icon">
                    <p>488/37/A, Municipal Council Place, 2nd stage,<br>Anuradhapura</p>
                </div>
                <div class="info-row">
                    <img src="photos/clock-contact section.png" alt="Clock" class="info-icon">
                    <p>Opening Hours<br>Mon - Sun 9.00 am - 6.00 pm</p>
                </div>
                <div class="info-row">
                    <img src="photos/phone-contact section.png" alt="Phone" class="info-icon">
                    <p>074-3630624 / 070-3630624 /<br>077-3038113</p>
                </div>
                <div class="info-row">
                    <img src="photos/mail-contact section.jpg" alt="Email" class="info-icon">
                    <p>mpzoneprinters2023@gmail.com</p>
                </div>
            </div>

            <div class="contact-right">
                <img src="photos/contact us.jpg" alt="Printing Shop Worker">
            </div>
        </div>
    </section>

    <footer class="site-footer">
        <p>© Copyright 2023-MP Zone Printers- Design by Group KB_1</p>
    </footer>

  @else

      <div class="logincontainer">
        <div class="login-card">
            <h1>Log in</h1>
            <p class="subtitle">Welcome back! please enter your details</p>
            @if ($errors->has('login_error'))
              <div class="alert-error">{{ $errors->first('login_error') }}</div>
            @endif
            <form action="/login" method="POST">
            @csrf
            <div class="input-group">
              <label for="Name">Name</label>
              <input type="text" name="loginname" required>
              @error('loginname')
                <span class="field-error">{{ $message }}</span>
              @enderror
            </div>

            <div class="input-group">
              <label for="password">Password</label>
              <input type="password" name="loginpassword" required>
              @error('loginpassword')
                <span class="field-error">{{ $message }}</span>
              @enderror
            </div>

            <button type="submit" class="login-btn">Log in</button>
            </form>
            <p class="signup-text">Don't have an account? Register <a href="/register">here</a></p>
        </div>
      </div>
    
  @endauth
</body>
</html>