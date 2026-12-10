
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product - CameraHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

    <header class="bg-gray-900 text-white p-6">
        <h1 class="text-3xl font-bold">📷 CameraHub Store</h1>
        <p>Edit Product Information</p>
    </header>

    <main class="max-w-3xl mx-auto p-6">

        <form action="{{ route('products.update', $product) }}"
              method="POST"
              enctype="multipart/form-data"
              class="bg-white p-6 rounded-xl shadow grid gap-4">

            @csrf
            @method('PUT')

            <label>Product Name</label>
            <input type="text" name="name"
                   value="{{ $product->name }}"
                   class="border p-3 rounded" required>

            <label>Category</label>
            <select name="category_id" class="border p-3 rounded" required>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ $product->category_id == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>

            <label>Price</label>
            <input type="number" name="price" step="0.01"
                   value="{{ $product->price }}"
                   class="border p-3 rounded" required>

            <label>Stock</label>
            <input type="number" name="stock"
                   value="{{ $product->stock }}"
                   class="border p-3 rounded" required>

            <label>Description</label>
            <textarea name="description"
                      class="border p-3 rounded">{{ $product->description }}</textarea>

            <label>Current Image</label>

            @if($product->image)
                <img src="{{ asset('storage/'.$product->image) }}"
                     class="w-40 rounded">
            @endif

            <label>Change Image (Optional)</label>
            <input type="file" name="image"
                   accept="image/jpeg,image/png,image/webp"
                   class="border p-3 rounded">

            <button class="bg-blue-700 text-white p-3 rounded font-bold">
                Update Product
            </button>

            <a href="{{ route('products.index') }}"
               class="text-center text-gray-600">
                Back to Products
            </a>

        </form>
    </main>
</body>
</html>
