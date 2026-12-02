<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Details</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <h1>Product Details</h1>

    <div class="details-card">
        <p><strong>Name:</strong> {{ $product->name }}</p>
        <p><strong>Description:</strong> {{ $product->description }}</p>
        <p><strong>Seller:</strong> {{ $product->seller->shop_name }}</p>
        <p><strong>Category:</strong> {{ $product->category->name }}</p>
        <p><strong>Price:</strong> {{ number_format($product->price, 2) }}</p>
        <p><strong>Quantity:</strong> {{ $product->quantity }}</p>

        @if ($product->image)
            <img
                src="{{ asset('storage/' . $product->image) }}"
                alt="{{ $product->name }}"
                width="150"
            >
        @endif
    </div>

    <h2>Order Items Containing This Product</h2>

    <div class="product-list">
        @forelse ($product->orderitems as $item)
            <div class="product-card">
                <p><strong>Order:</strong> #{{ $item->order->id }}</p>
                <p><strong>Customer:</strong> {{ $item->order->user->name }}</p>
                <p><strong>Quantity:</strong> {{ $item->quantity }}</p>
            </div>
        @empty
            <p>This product has not been ordered yet.</p>
        @endforelse
    </div>

    <a href="{{ route('products.index') }}">Back to products</a>
</body>
</html>