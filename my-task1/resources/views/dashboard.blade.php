<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <h1>Admin Dashboard</h1>

    <h2>Summary</h2>

    <ul class="dashboard-grid">
        <li><a href="{{ route('users.index') }}">Users <strong>{{ $usersCount }}</strong></a></li>
        <li><a href="{{ route('sellers.index') }}">Sellers <strong>{{ $sellersCount }}</strong></a></li>
        <li><a href="{{ route('catigores.index') }}">Categories <strong>{{ $categoriesCount }}</strong></a></li>
        <li><a href="{{ route('products.index') }}">Products <strong>{{ $productsCount }}</strong></a></li>
        <li><a href="{{ route('orders.index') }}">Orders <strong>{{ $ordersCount }}</strong></a></li>
    </ul>

    <div class="revenue-card">
        <h2>Total Revenue</h2>
        <p>{{ number_format($totalRevenue, 2) }}</p>
    </div>

    <h2>Recent Orders</h2>

    <div class="recent-orders">
        @forelse ($recentOrders as $order)
            <div class="recent-order">
                <strong>Order #{{ $order->id }}</strong>
                <span>Customer: {{ $order->user->name }}</span>
                <span>Date: {{ $order->created_at->format('Y-m-d') }}</span>
            </div>
        @empty
            <p>No orders found.</p>
        @endforelse
    </div>
</body>
</html>