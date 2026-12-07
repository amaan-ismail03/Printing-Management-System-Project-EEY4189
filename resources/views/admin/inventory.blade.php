<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/inventory.css') }}">
    <title>Inventory Management</title>
</head>
<body>
    <!-- navigation bar-->
    <div class="header">
        <h1>Inventory — Product Stock</h1>
        <div class="nav-links">
            <a href="{{ route('admin.dashboard') }}">Admin Dashboard</a>
            <a href="{{ route('admin.reports') }}">Reports</a>
        </div>
    </div>


        <!-- shows a one-time confirmation message after stock updates -->
    @if (session('success'))
        <div class="alert-success">{{ session('success') }}</div>
    @endif


    <!-- check for validation errors and lists each message -->
    @if ($errors->any())
        <div class="alert-error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    <!-- lists current stock levels and inline adjustment controls -->
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Product</th>
                <th>Stock Count</th>
                <th>Low Stock Alert At</th>
                <th>Stock Status</th>
                <th>Adjust Stock</th>
            </tr>
        </thead>
        <tbody>

            <!--loops through $products, or displays a fallback row if empty -->
            @forelse ($products as $product)

            <!--gets current stock state code like low, out, ok -->

                @php($status = $product->stockStatus())
                <tr>
                    <td>#{{ $product->id }}</td>
                    <td><strong>{{ $product->name }}</strong></td>
                    <td><strong>{{ $product->stock_quantity }}</strong></td>
                    <td>{{ $product->low_stock_threshold }}</td>
                    <td>
                        <span class="status-{{ $status }}">
                            {{ $product->stockStatusLabel() }}
                        </span>
                    </td>
                    <td>

                        <form class="adjust-form" action="{{ route('admin.inventory.update', $product) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            
                            <select name="mode">
                                <option value="adjust">Add / Subtract (+/-)</option>
                                <option value="set">Set Exact Count</option>
                            </select>

                            <input type="number" name="quantity" value="0" required title="Enter positive to add, negative to subtract, or exact count">

                            <input type="number" name="low_stock_threshold" value="{{ $product->low_stock_threshold }}" min="0" title="Low stock threshold">

                            <button type="submit">Update</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">No products found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>