<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Category Details</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <h1>Category Details</h1>

    <p><strong>Name:</strong> {{ $category->name }}</p>

    @if ($category->image)
        <img
            src="{{ asset('storage/' . $category->image) }}"
            alt="{{ $category->name }}"
            width="150"
        >
    @endif

    <h2>Products in This Category</h2>

    <div class="product-list">
        @forelse ($category->products as $product)
            <div class="product-card">
                @if ($product->image)
                    <img
                        src="{{ asset('storage/' . $product->image) }}"
                        alt="{{ $product->name }}"
                        width="80"
                    >
                @endif

                <h3>{{ $product->name }}</h3>
                <p><strong>Seller:</strong> {{ $product->seller->shop_name }}</p>
                <p><strong>Price:</strong> {{ $product->price }}</p>
                <p><strong>Quantity:</strong> {{ $product->quantity }}</p>
            </div>
        @empty
            <p>This category has no products yet.</p>
        @endforelse
    </div>

    <a href="{{ route('catigores.index') }}">Back to categories</a>
</body>
</html>