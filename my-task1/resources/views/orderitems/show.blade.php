<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Item Details</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <h1>Order Item Details</h1>

    <div class="details-card">
        <p><strong>Order:</strong> #{{ $orderItem->order->id }}</p>
        <p><strong>Customer:</strong> {{ $orderItem->order->user->name }}</p>
        <p><strong>Product:</strong> {{ $orderItem->product->name }}</p>
        <p><strong>Quantity:</strong> {{ $orderItem->quantity }}</p>

        <p>
            <strong>Current Unit Price:</strong>
            {{ number_format($orderItem->product->price, 2) }}
        </p>

        <p>
            <strong>Line Total:</strong>
            {{ number_format($orderItem->quantity * $orderItem->product->price, 2) }}
        </p>
    </div>

    <a href="{{ route('orderitems.index') }}">Back to order items</a>
</body>
</html>