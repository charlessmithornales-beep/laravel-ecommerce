
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CameraHub Store</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800">

    <header class="bg-gray-900 text-white p-6">
        <h1 class="text-3xl font-bold">📷 CameraHub Store</h1>
        <p class="text-gray-300">Your Photography Equipment Shop</p>
    </header>

    <main class="max-w-6xl mx-auto p-6">

        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        
<h2 class="text-2xl font-bold mb-4">Our Products</h2>

<form action="{{ route('products.index') }}" method="GET"
      class="bg-white p-4 rounded-xl shadow mb-6 flex flex-wrap gap-3">

    <input type="text"
           name="search"
           value="{{ request('search') }}"
           placeholder="Search products..."
           class="border p-3 rounded flex-1">

    <select name="category_id" class="border p-3 rounded">
        <option value="">All Categories</option>

        @foreach($categories as $category)
            <option value="{{ $category->id }}"
                {{ request('category_id') == $category->id ? 'selected' : '' }}>
                {{ $category->name }}
            </option>
        @endforeach
    </select>

    <button type="submit"
            class="bg-gray-900 text-white px-6 py-3 rounded">
        Search / Filter
    </button>

    <a href="{{ route('products.index') }}"
       class="bg-gray-300 px-6 py-3 rounded">
        Reset
    </a>
</form>


        <form action="{{ route('products.store') }}"
              method="POST"
              enctype="multipart/form-data"
              class="bg-white p-6 rounded-xl shadow mb-10 grid gap-4">

            @csrf

            <input type="text" name="name"
                   placeholder="Product Name"
                   class="border p-3 rounded" required>

            <select name="category_id" class="border p-3 rounded" required>
                <option value="">Select Category</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}">
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>

            <input type="number" name="price" step="0.01"
                   placeholder="Price (₱)"
                   class="border p-3 rounded" required>

            <input type="number" name="stock"
                   placeholder="Stock"
                   class="border p-3 rounded" required>

            <textarea name="description"
                      placeholder="Product Description"
                      class="border p-3 rounded" required></textarea>

            <label class="font-semibold">Product Image</label>
            <input type="file" name="image"
                   accept="image/jpeg,image/png,image/webp"
                   class="border p-3 rounded" required>

            <button class="bg-gray-900 text-white p-3 rounded font-bold hover:bg-gray-700">
                + Add Product
            </button>
        </form>

        <h2 class="text-2xl font-bold mb-4">Our Products</h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-5">

            @forelse($products as $product)
                <div class="bg-white rounded-xl shadow overflow-hidden">

                    @if($product->image)
                        <img src="{{ asset('storage/'.$product->image) }}"
                             class="w-full h-48 object-cover"
                             alt="{{ $product->name }}">
                    @endif

                    <div class="p-4">
                        <h3 class="font-bold text-lg">
                            {{ $product->name }}
                        </h3>

                        <a href="{{ route('products.show', $product) }}"
   class="text-green-600 font-bold">
    View Details
</a>

                        <p class="text-gray-500">
                            {{ $product->category->name }}
                        </p>

                        <p class="text-xl font-bold text-blue-700">
                            ₱{{ number_format($product->price, 2) }}
                        </p>

                        <p>Stock: {{ $product->stock }}</p>

                        <a href="{{ route('products.edit', $product) }}"
                           class="text-blue-600 font-bold">Edit</a>

                        <form action="{{ route('products.destroy', $product) }}"
                              method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600 font-bold ml-3"
                                    onclick="return confirm('Delete this product?')">
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <p class="text-gray-500">No products available yet.</p>
            @endforelse

        </div>

        <div class="mt-6">
            {{ $products->links() }}
        </div>

    </main>
</body>
</html>
