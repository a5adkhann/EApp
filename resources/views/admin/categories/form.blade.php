@include('admin.base.header')
<div class="p-6 overflow-y-auto">
    <form action="/dashboard/addcategory" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-4">
            <label for="name" class="block mb-2 font-semibold text-gray-700">Category Name</label>
            <input
                type="text"
                id="name"
                name="name"
                class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-indigo-500"
                placeholder="Enter category name"
                required
            >
        </div>

        <div class="mb-6">
            <label for="description" class="block mb-2 font-semibold text-gray-700">Description (optional)</label>
            <textarea
                id="description"
                name="description"
                rows="4"
                class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:ring-2 focus:ring-indigo-500"
                placeholder="Enter a description"
            ></textarea>
        </div>

        <div class="flex items-center justify-between">
            <a href="listcategories" class="text-gray-600 hover:text-gray-900">
                &larr; Back to Categories
            </a>

            <button
                type="submit"
                class="px-6 py-2 font-semibold text-white transition bg-indigo-600 rounded hover:bg-indigo-700"
            >
                {{ isset($category) ? 'Update' : 'Add' }} Category
            </button>
        </div>
    </form>
    </div>
@include('admin.base.footer')
