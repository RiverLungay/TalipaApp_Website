<x-layout>
    <div class="mx-auto px-6 py-8">

        <!-- Page Title -->
        <h1 class="text-3xl font-bold text-gray-800 mb-8">
            Admin Dashboard
        </h1>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12"> <!-- increased mb-10 -> mb-12 for more space -->

            <!-- Vendors -->
            <div class="bg-white shadow-md rounded-2xl p-6 border border-gray-100">
                <h3 class="text-gray-500 text-sm font-medium mb-2">Total Vendors</h3>
                <h2 class="text-3xl font-bold text-indigo-600">
                    {{ $totalVendors }}
                </h2>
            </div>

            <!-- Buyers -->
            <div class="bg-white shadow-md rounded-2xl p-6 border border-gray-100">
                <h3 class="text-gray-500 text-sm font-medium mb-2">Total Buyers</h3>
                <h2 class="text-3xl font-bold text-green-600">
                    {{ $totalBuyers }}
                </h2>
            </div>

            <!-- Products -->
            <div class="bg-white shadow-md rounded-2xl p-6 border border-gray-100">
                <h3 class="text-gray-500 text-sm font-medium mb-2">Total Products</h3>
                <h2 class="text-3xl font-bold text-blue-600">
                    {{ $totalProducts }}
                </h2>
            </div>

        </div>

        <!-- Products by Category -->
        <div class="bg-white shadow-md rounded-2xl p-6 border border-gray-100"> <!-- remove mt-10 -->
            <h3 class="text-lg font-semibold text-gray-700 mb-4">
                Products by Category
            </h3>

            <div class="overflow-x-auto">
                <table class="min-w-full text-left border-collapse">
                    
                    <thead>
                        <tr class="bg-gray-50 border-b">
                            <th class="px-4 py-3 text-sm font-semibold text-gray-600">
                                Category
                            </th>
                            <th class="px-4 py-3 text-sm font-semibold text-gray-600">
                                Total
                            </th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($productsByCategory as $category)
                            <tr class="border-b hover:bg-gray-50 transition">
                                <td class="px-4 py-3 text-gray-700">
                                    {{ $category->product_category }}
                                </td>
                                <td class="px-4 py-3 font-semibold text-gray-800">
                                    {{ $category->total }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>
        </div>

    </div>
</x-layout>