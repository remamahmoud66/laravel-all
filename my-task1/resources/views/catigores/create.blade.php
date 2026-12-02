<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Category</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <h1>Create Category</h1>

    <form action="{{ route('catigores.store') }}"
          method="POST"
          enctype="multipart/form-data">
        @csrf

        <label for="name">Name</label>
        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name') }}"
        >

        @error('name')
            <p>{{ $message }}</p>
        @enderror

        <label for="image">Image</label>
        <input
            type="file"
            id="image"
            name="image"
            accept="image/*"
            required
        >

        @error('image')
            <p>{{ $message }}</p>
        @enderror

        <button type="submit">Save Category</button>
    </form>
</body>
</html>