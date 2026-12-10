
<div class="max-w-3xl mx-auto p-6 bg-white shadow rounded-lg">
    <h1 class="text-2xl font-bold mb-4">Product Details</h1>

    @if ($product->image)
        <img src="{{ asset('storage/' . $product->image) }}"
             class="w-64 h-64 object-cover mb-4 rounded">
    @endif

    <h2 class="text-xl font-bold">{{ $product->name }}</h2>

    <p>Category: {{ $product->category->name ?? 'No Category' }}</p>
    <p>Price: ₱{{ number_format($product->price, 2) }}</p>
    <p>Stock: {{ $product->stock }}</p>
    <p class="mt-3">{{ $product->description }}</p>

    <a href="{{ route('products.index') }}"
       class="inline-block mt-4 text-blue-600 font-bold">
        Back to Products
    </a>
</div>
