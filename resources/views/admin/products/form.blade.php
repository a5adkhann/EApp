@include('admin.base.header')

<div class="p-6 overflow-y-auto">
    <h1 class="mb-6 text-2xl font-bold">
        {{ isset($product) ? 'Edit Product' : 'Add Product' }}
    </h1>

    <form action="" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- Product Name --}}
        <div class="mb-4">
            <label for="name" class="block mb-2 font-semibold text-gray-700">Product Name</label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name', $product->name ?? '') }}"
                class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-indigo-500"
                placeholder="Enter product name"
                required
            >
        </div>

        {{-- Category --}}
        <div class="mb-4">
            <label for="category_id" class="block mb-2 font-semibold text-gray-700">Category</label>
            <select
                id="category_id"
                name="category"
                class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-indigo-500"
                required
            >
                <option value="---">Select Category</option>
              
                <option value="Men">Men</option>
            </select>
        </div>

        {{-- Price --}}
        <div class="mb-4">
            <label for="price" class="block mb-2 font-semibold text-gray-700">Price ($)</label>
            <input
                type="number"
                id="price"
                name="price"
                value="{{ old('price', $product->price ?? '') }}"
                class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-indigo-500"
                placeholder="Enter product price"
                step="0.01"
                required
            >
        </div>

        {{-- Stock --}}
        <div class="mb-4">
            <label for="stock" class="block mb-2 font-semibold text-gray-700">Stock Quantity</label>
            <input
                type="number"
                id="stock"
                name="quantity"
                value="{{ old('stock', $product->stock ?? '') }}"
                class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-indigo-500"
                placeholder="Enter stock quantity"
                required
            >
        </div>

        {{-- Description --}}
        <div class="mb-4">
            <label for="description" class="block mb-2 font-semibold text-gray-700">Description</label>
            <textarea
                id="description"
                name="description"
                rows="4"
                class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-indigo-500"
                placeholder="Enter product description"
            >{{ old('description', $product->description ?? '') }}</textarea>
        </div>

        {{-- Status --}}
        <div class="mb-6">
            <label class="block mb-2 font-semibold text-gray-700">Status</label>
            <div class="flex items-center space-x-4">
                <label class="flex items-center space-x-2">
                    <input type="radio" name="status" value="active" 
                        class="form-radio">
                    <span>Active</span>
                </label>
                <label class="flex items-center space-x-2">
                    <input type="radio" name="status" value="inactive" 
                        class="form-radio">
                    <span>Inactive</span>
                </label>
            </div>
        </div>

        {{-- Buttons --}}
        <div class="flex items-center justify-between">
            <a href="listproducts" class="text-gray-600 hover:text-gray-900">
                &larr; Back to Products
            </a>

            <button
                type="submit"
                class="px-6 py-2 font-semibold text-white transition bg-indigo-600 rounded hover:bg-indigo-700"
            >
                {{ isset($product) ? 'Update' : 'Add' }} Product
            </button>
        </div>

    </form>
</div>

@include('admin.base.footer')
