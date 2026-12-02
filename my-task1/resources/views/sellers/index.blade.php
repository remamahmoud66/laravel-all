<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sellers</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <h1>Sellers</h1>

    <a href="{{ route('sellers.create') }}">Create Seller</a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Shop Name</th>
                <th>Owner Name</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($sellers as $seller)
                <tr>
                    <td>{{ $seller->id }}</td>
                    <td>{{ $seller->shop_name }}</td>
                    <td>{{ $seller->user->name }}</td>
                    <td>
                        <a href="{{ route('sellers.show', $seller->id) }}">View</a>
                        <a href="{{ route('sellers.edit', $seller->id) }}">Edit</a>

                        <form
                            class="inline-form"
                            action="{{ route('sellers.destroy', $seller->id) }}"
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
                    <td colspan="4">No sellers found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>