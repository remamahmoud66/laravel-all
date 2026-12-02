<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Category</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <h1>Edit Category</h1>

    <form action="{{ route('catigores.update', $category->id) }}"
          method="POST"
          enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label for="name">Name</label>
        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name', $category->name) }}"
        >

        @error('name')
            <p>{{ $message }}</p>
        @enderror

        <label>Current Image</label>

        @if ($category->image)
            <img
                src="{{ asset('storage/' . $category->image) }}"
                alt="{{ $category->name }}"
                width="120"
            >
        @endif

        <label for="image">Choose a new image (optional)</label>
        <input
            type="file"
            id="image"
            name="image"
            accept="image/*"
        >

        @error('image')
            <p>{{ $message }}</p>
        @enderror

        <button type="submit">Update Category</button>
    </form>
</body>
</html>