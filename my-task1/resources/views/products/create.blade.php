<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Product</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <h1>Create Product</h1>

    <form action="{{ route('products.store') }}"
          method="POST"
          enctype="multipart/form-data">
        @csrf

        <label for="seller_id">Seller</label>
        <select id="seller_id" name="seller_id" required>
            <option value="">Choose a seller</option>

            @foreach ($sellers as $seller)
                <option
                    value="{{ $seller->id }}"
                    {{ old('seller_id') == $seller->id ? 'selected' : '' }}
                >
                    {{ $seller->shop_name }}
                </option>
            @endforeach
        </select>

        @error('seller_id')
            <p>{{ $message }}</p>
        @enderror

        <label for="cat_id">Category</label>
        <select id="cat_id" name="cat_id" required>
            <option value="">Choose a category</option>

            @foreach ($categories as $category)
                <option
                    value="{{ $category->id }}"
                    {{ old('cat_id') == $category->id ? 'selected' : '' }}
                >
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        @error('cat_id')
            <p>{{ $message }}</p>
        @enderror

        <label for="name">Name</label>
        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name') }}"
            required
        >

        @error('name')
            <p>{{ $message }}</p>
        @enderror

        <label for="description">Description</label>
        <textarea id="description" name="description">{{ old('description') }}</textarea>

        @error('description')
            <p>{{ $message }}</p>
        @enderror

        <label for="quantity">Quantity</label>
        <input
            type="number"
            id="quantity"
            name="quantity"
            min="0"
            value="{{ old('quantity') }}"
            required
        >

        @error('quantity')
            <p>{{ $message }}</p>
        @enderror

        <label for="price">Price</label>
        <input
            type="number"
            id="price"
            name="price"
            min="0"
            step="0.01"
            value="{{ old('price') }}"
            required
        >

        @error('price')
            <p>{{ $message }}</p>
        @enderror

        <label for="image">Image</label>
        <input
            type="file"
            id="image"
            name="image"
            accept="image/*"
        >

        @error('image')
            <p>{{ $message }}</p>
        @enderror

        <button type="submit">Save Product</button>
    </form>
</body>
</html>