
        @include('admin.base.header')

        <!-- Content -->
        <main class="p-6 overflow-y-auto">

            <!-- Stats -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                <div class="bg-white p-5 rounded shadow">
                    <h3 class="text-gray-500 text-sm">Users</h3>
                    <p class="text-2xl font-bold">1,245</p>
                </div>
                <div class="bg-white p-5 rounded shadow">
                    <h3 class="text-gray-500 text-sm">Sales</h3>
                    <p class="text-2xl font-bold">$9,540</p>
                </div>
                <div class="bg-white p-5 rounded shadow">
                    <h3 class="text-gray-500 text-sm">Orders</h3>
                    <p class="text-2xl font-bold">320</p>
                </div>
                <div class="bg-white p-5 rounded shadow">
                    <h3 class="text-gray-500 text-sm">Revenue</h3>
                    <p class="text-2xl font-bold">$24,300</p>
                </div>
            </div>

            <!-- Table -->
            <div class="bg-white rounded shadow">
                <div class="p-4 border-b font-semibold">
                    Recent Users
                </div>
                <table class="w-full text-left">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="p-3">Name</th>
                            <th class="p-3">Email</th>
                            <th class="p-3">Role</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border-t">
                            <td class="p-3">John Doe</td>
                            <td class="p-3">john@mail.com</td>
                            <td class="p-3">Admin</td>
                        </tr>
                        <tr class="border-t">
                            <td class="p-3">Sara Smith</td>
                            <td class="p-3">sara@mail.com</td>
                            <td class="p-3">User</td>
                        </tr>
                        <tr class="border-t">
                            <td class="p-3">Mike Ross</td>
                            <td class="p-3">mike@mail.com</td>
                            <td class="p-3">User</td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </main>
   
        @include('admin.base.footer')