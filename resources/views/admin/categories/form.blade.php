@include('admin.base.header')
<div class="p-6 overflow-y-auto">
    <form action="/dashboard/addcategory" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-4">
            <label for="name" class="block text-gray-700 font-semibold mb-2">Category Name</label>
            <input
                type="text"
                id="name"
                name="name"
                class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                placeholder="Enter category name"
                required
            >
        </div>

        <div class="mb-6">
            <label for="description" class="block text-gray-700 font-semibold mb-2">Description (optional)</label>
            <textarea
                id="description"
                name="description"
                rows="4"
                class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                placeholder="Enter a description"
            ></textarea>
        </div>

        <div class="mb-6">
            <label for="image" class="block text-gray-700 font-semibold mb-2">Upload Image</label>
            <input type="file" name="image" class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-500">
        </div>

        <div class="flex justify-between items-center">
            <a href="listcategories" class="text-gray-600 hover:text-gray-900">
                &larr; Back to Categories
            </a>

            <button
                type="submit"
                class="bg-indigo-600 text-white font-semibold px-6 py-2 rounded hover:bg-indigo-700 transition"
            >
                {{ isset($category) ? 'Update' : 'Add' }} Category
            </button>
        </div>
    </form>
    </div>
@include('admin.base.footer')
