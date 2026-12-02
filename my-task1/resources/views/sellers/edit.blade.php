<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Seller</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <h1>Edit Seller</h1>

    <form action="{{ route('sellers.update', $seller->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="shop_name">Shop Name</label>
        <input
            type="text"
            id="shop_name"
            name="shop_name"
            value="{{ old('shop_name', $seller->shop_name) }}"
            required
        >

        @error('shop_name')
            <p>{{ $message }}</p>
        @enderror

        <label for="user_id">Owner</label>
        <select id="user_id" name="user_id" required>
            <option value="">Choose a user</option>

            @foreach ($users as $user)
                <option
                    value="{{ $user->id }}"
                    {{ old('user_id', $seller->user_id) == $user->id ? 'selected' : '' }}
                >
                    {{ $user->name }} — {{ $user->email }}
                </option>
            @endforeach
        </select>

        @error('user_id')
            <p>{{ $message }}</p>
        @enderror

        <button type="submit">Update Seller</button>
    </form>
</body>
</html>