<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="css/my_profile.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <title>Orders</title>
</head>
<body>
    <div class="container">
      <!-- Left Panel - User Navigation -->
      <aside class="profilePanel">
        <div class="sidebar-top">
          <img
            src="{{ asset('photos/profile-user.png') }}"
            alt="profile-user"
            class="sidebar-avatar"
          />

          <!-- Displays a greeting using the currently authenticated user's name -->
          <p class="greeting">Hello, {{ auth()->user()->name }}</p>

          <nav class="sidebar-nav">
            <a href="/my_profile" class="profile-btn">
              <span class="button-left">
                <i class="far fa-user"></i> My profile
              </span>
              <i class="fas fa-chevron-right button-right"></i>
            </a>
            <a href="/orders" class="profile-btn active">
              <span class="button-left">
                <i class="fa-solid fa-cart-shopping"></i> Orders
              </span>
              <i class="fas fa-chevron-right button-right"></i>
            </a>

            <!-- Checks whether the currently logged-in user is an administrator -->
            @if(auth()->user()->is_admin)
              <a href="{{ route('admin.dashboard') }}" class="profile-btn">
                <span class="button-left">
                  <i class="fa-solid fa-gauge-high"></i> Admin Dashboard
                </span>
                <i class="fas fa-chevron-right button-right"></i>
              </a>
            @endif
          </nav>
        </div>

        <form action="/logout" method="POST" class="logout-form">

          <!-- Adds a CSRF security token -->
          @csrf
          <button type="submit" class="profile-btn logout-btn">
            <span class="button-left">
              <i class="fas fa-sign-out-alt"></i> Log out
            </span>
          </button>
        </form>
      </aside>

      <!-- Right Panel - Main Content Area -->
      <main class="contentPanel">
        <a href="/home" class="back-link">
          <i class="fas fa-chevron-left"></i> Home
        </a>

        <!-- Profile Header Card -->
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

        <!-- Flash Messages -->
        <!-- Displays a success message stored in the session if available -->
        @if(session('success'))
          <div class="info-card" style="margin-bottom: 16px;">

            <!-- Shows the success message in green -->
            <span class="info-value" style="color: #15803d;">{{ session('success') }}</span>
          </div>
        @endif

        <!-- Displays an error message stored in the session if available -->
        @if(session('error'))
          <div class="info-card" style="margin-bottom: 16px;">

          <!-- Shows the error message in red -->
            <span class="info-value" style="color: #b91c1c;">{{ session('error') }}</span>
          </div>
        @endif

        <!-- Orders Section -->

        <!-- Checks whether the orders collection is empty -->
        @if($orders->isEmpty())
          <div class="info-card">
            <span class="info-value">You have no orders yet.</span>
          </div>
        @else
          <div class="orders-table-wrapper">
            <table class="orders-table">
              <thead>
                <tr>
                  <th>Order #</th>
                  <th>Status</th>
                  <th>Delivery Status</th>
                  <th>Product</th>
                  <th>Quantity</th>
                  <th>Customization</th>
                  <th>File</th>
                  <th>Total</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>

                <!-- Loops through every order belonging to the user -->
                @foreach($orders as $order)

                  <!--
                      PHP block used to prepare order-related variables.

                      deliveryStatus:
                      Gets the order's delivery status.
                      If it is null, the default value becomes 'pending'.

                      canCancel:
                      Determines whether the order can be cancelled.
                      Cancellation is allowed only when both order status
                      and delivery status are pending.
                  -->
                  @php
                    $deliveryStatus = $order->delivery_status ?? 'pending';
                    $canCancel = $order->status === 'pending' && $deliveryStatus === 'pending';
                  @endphp

                  <!--
                      Loops through all products/items belonging to this order.
                      One order can contain multiple order items.
                  -->
                  @foreach($order->items as $item)
                    <tr>
                      <td>#{{ $order->id }}</td>
                      <td>
                        <span class="order-status status-{{ strtolower($order->status) }}">
                          <!-- ucfirst() capitalizes the first letter -->
                          {{ ucfirst($order->status) }}
                        </span>
                      </td>
                      <td>
                        <span class="delivery-status delivery-{{ strtolower(str_replace(' ', '-', $deliveryStatus)) }}">

                        
                          {{ ucwords(str_replace('_', ' ', $deliveryStatus)) }}
                        </span>
                      </td>
                      <td>{{ $item->product->name }}</td>
                      <td>{{ $item->quantity }}</td>
                      <td>

                        <!-- Displays the customization options as a list -->
                        @if(!empty($item->options))
                          <ul class="option-list">
                            @foreach($item->options as $key => $value)

                              <!-- Displays the option name and its value -->
                              <li><strong>{{ ucfirst($key) }}:</strong> {{ $value }}</li>
                            @endforeach
                          </ul>
                        @else
                          <span class="muted-text">—</span>
                        @endif
                      </td>
                      <td>

                         <!-- Checks whether the customer uploaded a file -->
                        @if($item->file_path)
                          <a href="{{ asset('storage/' . $item->file_path) }}" target="_blank" class="file-link">
                            <i class="fas fa-paperclip"></i> View File
                          </a>
                        @else
                          <span class="muted-text">—</span>
                        @endif
                      </td>
                      <td class="order-total">{{ $order->total_price }}</td>
                      <td>

                        <!-- checks if the order can cancel -->
                        @if($canCancel)
                          <form action="{{ route('orders.cancel', $order->id) }}" method="POST" style="display:inline;">
                            @csrf

                            <!-- update request -->
                            @method('PATCH')
                            <button type="submit" class="cancel-btn" onclick="return confirm('Cancel Order #{{ $order->id }}?')">
                              Cancel
                            </button>
                          </form>
                        @else
                          <span class="muted-text">—</span>
                        @endif
                      </td>
                    </tr>
                  @endforeach
                @endforeach
              </tbody>
            </table>
          </div>
        @endif
      </main>
    </div>
</body>
</html>