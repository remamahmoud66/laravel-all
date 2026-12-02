<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <h1>Categories</h1>

    <a href="{{ route('catigores.create') }}">Create Category</a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Name</th>
                <th>Products Count</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($categories as $category)
                <tr>
                    <td>{{ $category->id }}</td>

                    <td>
                        @if ($category->image)
                            <img
                                src="{{ asset('storage/' . $category->image) }}"
                                alt="{{ $category->name }}"
                                width="80"
                            >
                        @endif
                    </td>

                    <td>{{ $category->name }}</td>
                    <td>{{ $category->products->count() }}</td>

                    <td>
                        <a href="{{ route('catigores.show', $category->id) }}">View</a>
                        <a href="{{ route('catigores.edit', $category->id) }}">Edit</a>

                        <form
                            class="inline-form"
                            action="{{ route('catigores.destroy', $category->id) }}"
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
                    <td colspan="5">No categories found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>