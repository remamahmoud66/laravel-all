<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Order Item</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <h1>Edit Order Item</h1>

    <form action="{{ route('orderitems.update', $orderItem->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="order_id">Order</label>
        <select id="order_id" name="order_id" required>
            @foreach ($orders as $order)
                <option
                    value="{{ $order->id }}"
                    {{ old('order_id', $orderItem->order_id) == $order->id ? 'selected' : '' }}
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
            @foreach ($products as $product)
                <option
                    value="{{ $product->id }}"
                    {{ old('product_id', $orderItem->product_id) == $product->id ? 'selected' : '' }}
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
            value="{{ old('quantity', $orderItem->quantity) }}"
            required
        >

        @error('quantity')
            <p>{{ $message }}</p>
        @enderror

        <button type="submit">Update Order Item</button>
    </form>
</body>
</html>