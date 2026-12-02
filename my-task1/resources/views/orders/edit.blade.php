<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Order</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <h1>Edit Order</h1>

    <form action="{{ route('orders.update', $order->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="user_id">Customer</label>
        <select id="user_id" name="user_id" required>
            @foreach ($users as $user)
                <option
                    value="{{ $user->id }}"
                    {{ old('user_id', $order->user_id) == $user->id ? 'selected' : '' }}
                >
                    {{ $user->name }} — {{ $user->email }}
                </option>
            @endforeach
        </select>

        @error('user_id')
            <p>{{ $message }}</p>
        @enderror

        <button type="submit">Update Order</button>
    </form>
</body>
</html>