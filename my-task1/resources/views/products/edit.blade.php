<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <h1>Edit Product</h1>

    <form action="{{ route('products.update', $product->id) }}"
          method="POST"
          enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label for="seller_id">Seller</label>
        <select id="seller_id" name="seller_id" required>
            @foreach ($sellers as $seller)
                <option
                    value="{{ $seller->id }}"
                    {{ old('seller_id', $product->seller_id) == $seller->id ? 'selected' : '' }}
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
            @foreach ($categories as $category)
                <option
                    value="{{ $category->id }}"
                    {{ old('cat_id', $product->cat_id) == $category->id ? 'selected' : '' }}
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
            value="{{ old('name', $product->name) }}"
            required
        >

        @error('name')
            <p>{{ $message }}</p>
        @enderror

        <label for="description">Description</label>
        <textarea id="description" name="description">{{ old('description', $product->description) }}</textarea>

        @error('description')
            <p>{{ $message }}</p>
        @enderror

        <label for="quantity">Quantity</label>
        <input
            type="number"
            id="quantity"
            name="quantity"
            min="0"
            value="{{ old('quantity', $product->quantity) }}"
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
            value="{{ old('price', $product->price) }}"
            required
        >

        @error('price')
            <p>{{ $message }}</p>
        @enderror

        <label>Current Image</label>

        @if ($product->image)
            <img
                src="{{ asset('storage/' . $product->image) }}"
                alt="{{ $product->name }}"
                width="120"
            >
        @else
            <p>No image</p>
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

        <button type="submit">Update Product</button>
    </form>
</body>
</html>