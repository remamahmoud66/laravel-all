<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Order Item</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <h1>Create Order Item</h1>

    <form action="{{ route('orderitems.store') }}" method="POST">
        @csrf

        <label for="order_id">Order</label>
        <select id="order_id" name="order_id" required>
            <option value="">Choose an order</option>

            @foreach ($orders as $order)
                <option
                    value="{{ $order->id }}"
                    {{ old('order_id') == $order->id ? 'selected' : '' }}
                >
                    Order #{{ $order->id }} — {{ $order->user->name }}
                </option>
            @endforeach
        </select>

        @error('order_id')
            <p>{{ $message }}</p>
        @enderror

        <label for="product_id">Product</label>
        <select id="product_id" name="product_id" required>
            <option value="">Choose a product</option>

            @foreach ($products as $product)
                <option
                    value="{{ $product->id }}"
                    {{ old('product_id') == $product->id ? 'selected' : '' }}
                >
                    {{ $product->name }} — {{ number_format($product->price, 2) }}
                </option>
            @endforeach
        </select>

        @error('product_id')
            <p>{{ $message }}</p>
        @enderror

        <label for="quantity">Quantity</label>
        <input
            type="number"
            id="quantity"
            name="quantity"
            min="1"
            value="{{ old('quantity', 1) }}"
            required
        >

        @error('quantity')
            <p>{{ $message }}</p>
        @enderror

        <button type="submit">Save Order Item</button>
    </form>
</body>
</html>