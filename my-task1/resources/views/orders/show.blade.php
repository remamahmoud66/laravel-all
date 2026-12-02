<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Details</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <h1>Order Details</h1>

    <div class="details-card">
        <p><strong>Order ID:</strong> {{ $order->id }}</p>
        <p><strong>Customer:</strong> {{ $order->user->name }}</p>
        <p><strong>Email:</strong> {{ $order->user->email }}</p>
    </div>

    <h2>Order Items</h2>

    <table>
        <thead>
            <tr>
                <th>Product</th>
                <th>Quantity</th>
                <th>Current Unit Price</th>
                <th>Line Total</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($order->orderitems as $item)
                <tr>
                    <td>{{ $item->product->name }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>{{ number_format($item->product->price, 2) }}</td>
                    <td>
                        {{ number_format($item->quantity * $item->product->price, 2) }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">This order has no items yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <h3>
        Total:
        {{ number_format(
            $order->orderitems->sum(
                fn ($item) => $item->quantity * $item->product->price
            ),
            2
        ) }}
    </h3>

    <a href="{{ route('orders.edit', $order->id) }}">Edit Order</a>
    <a href="{{ route('orders.index') }}">Back to orders</a>
</body>
</html>