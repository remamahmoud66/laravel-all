<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <h1>Orders</h1>

    <a href="{{ route('orders.create') }}">Create Order</a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Customer</th>
                <th>Items Count</th>
                <th>Total</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($orders as $order)
                <tr>
                    <td>{{ $order->id }}</td>
                    <td>{{ $order->user->name }}</td>
                    <td>{{ $order->orderitems->count() }}</td>
                    <td>
                        {{ number_format(
                            $order->orderitems->sum(
                                fn ($item) => $item->quantity * $item->product->price
                            ),
                            2
                        ) }}
                    </td>
                    <td>
                        <a href="{{ route('orders.show', $order->id) }}">View</a>
                        <a href="{{ route('orders.edit', $order->id) }}">Edit</a>

                        <form
                            class="inline-form"
                            action="{{ route('orders.destroy', $order->id) }}"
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
                    <td colspan="5">No orders found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>