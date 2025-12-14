@include('admin.base.header')

<div class="p-6 overflow-y-auto">
    <h1 class="text-2xl font-bold mb-6">
        {{ isset($product) ? 'Edit Product' : 'Add Product' }}
    </h1>

    <form action="" method="POST" enctype="multipart/form-data">
        @csrf
        @if(isset($product))
            @method('PUT')
        @endif

        {{-- Product Name --}}
        <div class="mb-4">
            <label for="name" class="block text-gray-700 font-semibold mb-2">Product Name</label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name', $product->name ?? '') }}"
                class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                placeholder="Enter product name"
                required
            >
        </div>

        {{-- Category --}}
        <div class="mb-4">
            <label for="category_id" class="block text-gray-700 font-semibold mb-2">Category</label>
            <select
                id="category_id"
                name="category_id"
                class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                required
            >
                <option value="">Select Category</option>
              
                <option value="Men">Men</option>
            </select>
        </div>

        {{-- Price --}}
        <div class="mb-4">
            <label for="price" class="block text-gray-700 font-semibold mb-2">Price ($)</label>
            <input
                type="number"
                id="price"
                name="price"
                value="{{ old('price', $product->price ?? '') }}"
                class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                placeholder="Enter product price"
                step="0.01"
                required
            >
        </div>

        {{-- Stock --}}
        <div class="mb-4">
            <label for="stock" class="block text-gray-700 font-semibold mb-2">Stock Quantity</label>
            <input
                type="number"
                id="stock"
                name="stock"
                value="{{ old('stock', $product->stock ?? '') }}"
                class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                placeholder="Enter stock quantity"
                required
            >
        </div>

        {{-- Product Image --}}
        <div class="mb-4">
            <label for="image" class="block text-gray-700 font-semibold mb-2">Product Image</label>
            <input
                type="file"
                id="image"
                name="image"
                class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500"
            >
            @if(isset($product) && $product->image)
                <img src="{{ asset('storage/' . $product->image) }}" alt="Product Image" class="mt-2 w-32 h-32 object-cover rounded">
            @endif
        </div>

        {{-- Description --}}
        <div class="mb-4">
            <label for="description" class="block text-gray-700 font-semibold mb-2">Description</label>
            <textarea
                id="description"
                name="description"
                rows="4"
                class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                placeholder="Enter product description"
            >{{ old('description', $product->description ?? '') }}</textarea>
        </div>

        {{-- Status --}}
        <div class="mb-6">
            <label class="block text-gray-700 font-semibold mb-2">Status</label>
            <div class="flex items-center space-x-4">
                <label class="flex items-center space-x-2">
                    <input type="radio" name="status" value="active" 
                        {{ old('status', $product->status ?? 'active') == 'active' ? 'checked' : '' }} 
                        class="form-radio">
                    <span>Active</span>
                </label>
                <label class="flex items-center space-x-2">
                    <input type="radio" name="status" value="inactive" 
                        {{ old('status', $product->status ?? '') == 'inactive' ? 'checked' : '' }} 
                        class="form-radio">
                    <span>Inactive</span>
                </label>
            </div>
        </div>

        {{-- Buttons --}}
        <div class="flex justify-between items-center">
            <a href="listproducts" class="text-gray-600 hover:text-gray-900">
                &larr; Back to Products
            </a>

            <button
                type="submit"
                class="bg-indigo-600 text-white font-semibold px-6 py-2 rounded hover:bg-indigo-700 transition"
            >
                {{ isset($product) ? 'Update' : 'Add' }} Product
            </button>
        </div>

    </form>
</div>

@include('admin.base.footer')
