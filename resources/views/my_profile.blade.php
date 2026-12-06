<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="css/my_profile.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <title>My Profile</title>
</head>
  <body>
    {{-- Main two-column layout --}}
    <div class="container">
      {{-- Left Panel - User Navigation --}}
      <div class="profilePanel">
        <div class="sidebar-top">
          <img
            src="photos/profile-user.png"
            alt="profile-user"
            class="sidebar-avatar"
          />
          <p class="greeting">Hello, {{ auth()->user()->name }}</p>

          {{-- Sidebar Navigation Links --}}
          <nav class="sidebar-nav">
            <a href="#" class="profile-btn active">
              <span class="button-left">
                <i class="far fa-user"></i> My profile
              </span>
              <i class="fas fa-chevron-right button-right"></i>
            </a>
            <a href="/orders" class="profile-btn">
              <span class="button-left">
                <i class="fa-solid fa-cart-shopping"></i> Orders
              </span>
              <i class="fas fa-chevron-right button-right"></i>
            </a>
            {{-- Show Admin Dashboard link only if the user has the admin privileges --}}
            @if(auth()->user()->is_admin)
              <a href="/admin" class="profile-btn">
                <span class="button-left">
                  <i class="fa-solid fa-gauge-high"></i> Admin Dashboard
                </span>
                <i class="fas fa-chevron-right button-right"></i>
              </a>
            @endif
          </nav>
        </div>

        {{-- logout form --}}
        <form action="/logout" method="POST" class="logout-form">
          @csrf
          <button type="submit" class="profile-btn logout-btn">
            <span class="button-left">
              <i class="fas fa-sign-out-alt"></i> Log out
            </span>
          </button>
        </form>
      </div>

      {{-- Right Panel - Main Content Area --}}
      <main class="contentPanel">
        <a href="/home" class="back-link">
          <i class="fas fa-chevron-left"></i> Home
        </a>

        {{-- Profile Header Card --}}
        <div class="profile-header-card">
          <img
            src="{{ asset('photos/profile-user.png') }}"
            alt="profile-user"
            class="profile-header-img"
          />
          <div class="profile-header-text">
            <h1>{{ auth()->user()->name }}</h1>
            <p>{{ auth()->user()->email }}</p>
          </div>
        </div>

        {{-- User Info Cards (Displays user details) --}}
        <div class="info-list">
          <div class="info-card">
            <span class="info-label">Name</span>
            <span class="info-value">{{ auth()->user()->name }}</span>
          </div>

          <div class="info-card">
            <span class="info-label">Email</span>
            <span class="info-value">{{ auth()->user()->email }}</span>
          </div>

          <div class="info-card">
            <span class="info-label">Mobile number</span>
            <span class="info-value">{{ auth()->user()->phone_number }}</span>
          </div>

          <div class="info-card">
            <span class="info-label">Address</span>
            <span class="info-value">{{ auth()->user()->address }}</span>
          </div>
        </div>

        {{-- Edit action button --}}
        <div class="action-row">
          <a href="/edit-profile" class="edit-button">Edit</a>
        </div>
      </main>
    </div>
  </body>
</html>