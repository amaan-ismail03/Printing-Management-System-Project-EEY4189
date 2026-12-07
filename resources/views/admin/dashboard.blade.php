<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="css/adminDashboard.css">
    <title>Admin Dashboard</title>
</head>
<body>
  <!--site header & primary navigation -->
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

    <main class="page">
      <div class="breadcrumb">
        <a href="{{ url('/home') }}">Home</a> / Admin Dashboard
      </div>

      <section class="card">
        <h2>Admin Dashboard</h2>

<!-- Flash messages and validation feedback -->
        @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        @if($errors->any())
        <div class="alert alert-error">
          <ul>
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
        @endif

        <!-- Orders table: renders one row per order item so each file is visible -->
        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th>Order ID</th>
                <th>User</th>
                <th>Status</th>
                <th>Delivery Status</th>
                <th>Payment Status</th>
                <th>Product</th>
                <th>Quantity</th>
                <th>Options</th>
                <th>File</th>
                <th>Action</th>
              </tr>
            </thead>

            <tbody>
              <!-- loops through $orders, or shows the empty state when none exist -->
              @forelse($orders as $order)

              <!-- blocks cancellation if the order is completed, cancelled, or already delivered -->
                @php
                  $deliveryStatus = $order->delivery_status ?? 'pending';
                  $canAdminCancel = !in_array($order->status, ['completed', 'cancelled']) && $deliveryStatus !== 'delivered';
                @endphp

                <!--loops through every line item inside the current order -->
                @foreach($order->items as $item)
                <tr>
                  <td>{{ $order->id }}</td>

                  <td>{{ $order->user->name }}</td>

                  <!-- Auto-submit dropdowns for quick inline status updates -->
                  <td>
                    <!-- route(): sends status updates to the admin order status route -->
                    <form
                      action="{{ route('admin.orders.updateStatus', $order->id) }}"
                      method="POST"
                    >
                      @csrf @method('PATCH')
                    <!--save the new status after selection -->
                      <select name="status" onchange="this.form.submit()">
                        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                        <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                      </select>
                    </form>
                  </td>

                  <td>
                    <!-- sends delivery status updates for this order -->
                    <form
                      action="{{ route('admin.orders.updateStatus', $order->id) }}"
                      method="POST"
                    >
                      @csrf @method('PATCH')
                    <!--submits the form as soon as delivery status changes -->
                      <select
                        name="delivery_status"
                        onchange="this.form.submit()"
                      >
                        <option value="pending" {{ $order->delivery_status == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="begun" {{ $order->delivery_status == 'begun' ? 'selected' : '' }}>Begun</option>
                        <option value="delivered" {{ $order->delivery_status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                      </select>
                    </form>
                  </td>

                  <td>
                    <form
                      action="{{ route('admin.orders.updateStatus', $order->id) }}"
                      method="POST"
                    >
                      @csrf @method('PATCH')

                      <select name="payment_status" onchange="this.form.submit()">
                        <option value="unpaid" {{ $order->payment_status == 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                        <option value="pending_verification" {{ $order->payment_status == 'pending_verification' ? 'selected' : '' }}>Pending Verification</option>
                        <option value="paid" {{ $order->payment_status == 'paid' ? 'selected' : '' }}>Paid</option>
                        <option value="failed" {{ $order->payment_status == 'failed' ? 'selected' : '' }}>Failed</option>
                      </select>
                    </form>
                  </td>

                  <td>{{ $item->product->name }}</td>
                  <td>{{ $item->quantity }}</td>


                  <!-- Custom product options such as paper size or finish -->
                  <td>
                    
                    @if(!empty($item->options))
                      @foreach($item->options as $key => $value)
                        {{ ucfirst($key) }}: {{ $value }}<br />
                      @endforeach
                    @else
                      -
                    @endif
                  </td>

                  <!-- Customer-uploaded file here the action -->
                  <td>
                    @if($item->file_path)
                    <div class="file-actions">
                      <a
                        class="btn btn-blue"
                        href="{{ Storage::url($item->file_path) }}"
                        target="_blank"
                        >View</a
                      >
                      <!--builds the download link for this order item -->
                      <a
                        class="btn btn-green"
                        href="{{ route('admin.download', $item->id) }}"
                        >Download</a
                      >
                    </div>
                    @else
                      -
                    @endif
                  </td>

                  <td>
                    @if($canAdminCancel)

                    <!--sends PATCH request to cancel this order -->
                      <form action="{{ route('admin.orders.cancel', $order->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('PATCH')

                        <!--prompts the admin to confirm before cancelling -->
                        <button type="submit" class="btn btn-red" onclick="return confirm('Cancel Order #{{ $order->id }}?')">
                          Cancel
                        </button>
                      </form>
                    @else
                      -
                    @endif
                  </td>
                </tr>
                @endforeach
              @empty
              <tr>
                <td colspan="10" class="empty">No orders yet.</td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>

       <!-- Shortcuts to reports and inventory management -->
        <div class="footer-actions">
          <a class="btn btn-green btn-pill" href="{{ route('admin.reports') }}"
            >View Reports</a
          >
          <!--links to the admin inventory screen -->
          <a
            class="btn btn-green btn-pill"
            href="{{ route('admin.inventory') }}"
            >Manage Inventory</a
          >
        </div>
      </section>
    </main>
</body>
</html>