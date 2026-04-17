<x-layout>
    <div x-data="productManager()" class="p-6 space-y-4">

        <!-- Search Form -->
        <form method="GET" action="{{ route('admin.productManage') }}" class="flex gap-2 mb-4">
            <input type="text" name="search" value="{{ $search }}" placeholder="Search product..."
                   class="border rounded p-2 flex-1 focus:outline-none focus:ring-2 focus:ring-blue-400">
            <button class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 transition">
                Search
            </button>
        </form>

        <!-- Products Table -->
        <div class="overflow-x-auto">
            <table class="w-full border border-gray-200 rounded">
                <thead class="bg-gray-100">
                <tr>
                    <th class="p-2 text-left border-b">ID</th>
                    <th class="p-2 text-left border-b">Product</th>
                    <th class="p-2 text-left border-b">Price</th>
                    <th class="p-2 text-left border-b">Actions</th>
                </tr>
                </thead>
                <tbody>
                @foreach($products as $product)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="p-2">{{ $product->id }}</td>
                        <td class="p-2">{{ $product->product_name }}</td>
                        <td class="p-2">₱{{ $product->product_price }}</td>
                        <td class="p-2 space-x-2">
                            <!-- View Button -->
                            <button @click="openView({
                                    id: {{ $product->id }},
                                    name: '{{ $product->product_name }}',
                                    price: '{{ $product->price }}',
                                    description: '{{ $product->description }}',
                                    image: '{{ asset('storage/'.$product->product_image) }}'
                                })"
                                    class="text-blue-500 hover:underline">
                                View
                            </button>

                            <!-- Edit Button -->
                            <button @click="openEdit({
                                    id: {{ $product->id }},
                                    name: '{{ $product->product_name }}',
                                    price: '{{ $product->price }}',
                                    description: '{{ $product->description }}',
                                    image: '{{ asset('storage/'.$product->product_image) }}'
                                })"
                                    class="text-yellow-500 hover:underline">
                                Edit
                            </button>

                            <!-- Delete Form -->
                            <form action="{{ route('admin.productManage.delete',$product->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-500 hover:underline" onclick="return confirm('Delete this product?')">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        {{ $products->links() }}

        <!-- VIEW MODAL -->
        <div x-show="viewModal" x-transition.opacity class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50">
            <div @click.stop class="bg-white rounded-xl shadow-lg w-11/12 max-w-md p-6 relative">
                <!-- Header -->
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-xl font-semibold text-gray-800">Product Details</h2>
                    <button @click="viewModal=false" class="text-gray-500 hover:text-gray-700 text-lg font-bold">&times;</button>
                </div>

                <!-- Content -->
                <img :src="selected.image" class="w-full h-48 object-cover rounded mb-3">
                <p><span class="font-semibold">Name:</span> <span x-text="selected.name"></span></p>
                <p><span class="font-semibold">Price:</span> ₱<span x-text="selected.price"></span></p>
                <p><span class="font-semibold">Description:</span> <span x-text="selected.description"></span></p>

                <!-- Back Button -->
                <div class="mt-4 flex justify-end">
                    <button @click="viewModal=false" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-md transition">
                        Back
                    </button>
                </div>
            </div>
        </div>

        <!-- EDIT MODAL -->
        <div x-show="editModal" x-transition.opacity class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50">
            <div @click.stop class="bg-white rounded-xl shadow-lg w-11/12 max-w-md p-6 relative">
                <!-- Header -->
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-xl font-semibold text-gray-800">Edit Product</h2>
                    <button @click="editModal=false" class="text-gray-500 hover:text-gray-700 text-lg font-bold">&times;</button>
                </div>

                <!-- Form -->
                <form :action="'/admin/productManage/'+selected.id" method="POST" enctype="multipart/form-data" class="space-y-3">
                    @csrf
                    @method('PUT')

                    <input type="text" name="product_name" x-model="selected.name" class="border rounded-md p-2 w-full focus:outline-none focus:ring-2 focus:ring-blue-400">
                    <input type="number" name="price" x-model="selected.price" class="border rounded-md p-2 w-full focus:outline-none focus:ring-2 focus:ring-blue-400">
                    <textarea name="description" x-model="selected.description" class="border rounded-md p-2 w-full focus:outline-none focus:ring-2 focus:ring-blue-400"></textarea>
                    <input type="file" name="product_image" class="border rounded-md p-2 w-full">

                    <div class="flex justify-end gap-2 mt-4">
                        <button type="button" @click="editModal=false" class="bg-gray-400 hover:bg-gray-500 text-white px-4 py-2 rounded-md transition">
                            Cancel
                        </button>
                        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md transition">
                            Update
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>

    <script>
        function productManager() {
            return {
                viewModal: false,
                editModal: false,
                selected: {},

                openView(product) {
                    this.selected = product;
                    this.viewModal = true;
                },

                openEdit(product) {
                    this.selected = product;
                    this.editModal = true;
                }
            }
        }
    </script>
</x-layout>