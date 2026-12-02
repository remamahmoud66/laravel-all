<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Order</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <h1>Create Order</h1>

    <form action="{{ route('orders.store') }}" method="POST">
        @csrf

        <label for="user_id">Customer</label>
        <select id="user_id" name="user_id" required>
            <option value="">Choose a user</option>

            @foreach ($users as $user)
                <option
                    value="{{ $user->id }}"
                    {{ old('user_id') == $user->id ? 'selected' : '' }}
                >
                    {{ $user->name }} — {{ $user->email }}
                </option>
            @endforeach
        </select>

        @error('user_id')
            <p>{{ $message }}</p>
        @enderror

        <button type="submit">Save Order</button>
    </form>
</body>
</html>