<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Items</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <h1>Order Items</h1>

    <a href="{{ route('orderitems.create') }}">Create Order Item</a>

    <table>
        <thead>
            <tr>
                <th>Order</th>
                <th>Customer</th>
                <th>Product</th>
                <th>Quantity</th>
                <th>Unit Price</th>
                <th>Line Total</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($orderItems as $item)
                <tr>
                    <td>Order #{{ $item->order->id }}</td>
                    <td>{{ $item->order->user->name }}</td>
                    <td>{{ $item->product->name }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>{{ number_format($item->product->price, 2) }}</td>
                    <td>
                        {{ number_format($item->quantity * $item->product->price, 2) }}
                    </td>
                    <td>
                        <a href="{{ route('orderitems.show', $item->id) }}">View</a>
                        <a href="{{ route('orderitems.edit', $item->id) }}">Edit</a>

                        <form
                            class="inline-form"
                            action="{{ route('orderitems.destroy', $item->id) }}"
                            method="POST"
                        >
                            @csrf
                            @method('DELETE')
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No order items found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>