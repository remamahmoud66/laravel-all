<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seller Details</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <h1>Seller Details</h1>

    <div class="details-card">
        <p><strong>Shop:</strong> {{ $seller->shop_name }}</p>
        <p><strong>Owner:</strong> {{ $seller->user->name }}</p>
        <p><strong>Email:</strong> {{ $seller->user->email }}</p>
    </div>

    <h2>Products</h2>

    <div class="product-list">
        @forelse ($seller->products as $product)
            <div class="product-card">
                <h3>{{ $product->name }}</h3>
                <p><strong>Category:</strong> {{ $product->category->name }}</p>
                <p><strong>Price:</strong> {{ number_format($product->price, 2) }}</p>
                <p><strong>Quantity:</strong> {{ $product->quantity }}</p>
            </div>
        @empty
            <p>This seller has no products yet.</p>
        @endforelse
    </div>

    <a href="{{ route('sellers.index') }}">Back to sellers</a>
</body>
</html>