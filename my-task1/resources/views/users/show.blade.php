<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Details</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <h1>User Details</h1>

    <div class="details-card">
        <p><strong>ID:</strong> {{ $user->id }}</p>
        <p><strong>Name:</strong> {{ $user->name }}</p>
        <p><strong>Email:</strong> {{ $user->email }}</p>
    </div>

    <h2>Seller</h2>

    @if ($user->seller)
        <div class="details-card">
            <p><strong>Shop:</strong> {{ $user->seller->shop_name }}</p>
            <a href="{{ route('sellers.show', $user->seller->id) }}">View Seller</a>
        </div>
    @else
        <p>This user has no seller record.</p>
    @endif

    <h2>Orders</h2>

    <table>
        <thead>
            <tr>
                <th>Order</th>
                <th>Items Count</th>
                <th>Total</th>
                <th>Details</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($user->orders as $order)
                <tr>
                    <td>Order #{{ $order->id }}</td>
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
                        <a href="{{ route('orders.show', $order->id) }}">View Order</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">This user has no orders.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <a href="{{ route('users.index') }}">Back to users</a>
</body>
</html>