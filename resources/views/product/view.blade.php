<x-userLayout>
    <!-- Flash Messages -->
    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded mb-6">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded mb-6">
            {{ session('error') }}
        </div>
    @endif



    <!-- Main Grid -->
    <div class="grid gap-6 md:grid-cols-3 m-4">

        <!-- Left Column: Image & Description -->
        <div class="md:col-span-2 bg-white rounded-xl shadow-md p-6 border border-gray-200">
            <!-- Product Image -->
            <div class="flex justify-center mb-6">
                <div class="w-full max-w-md h-64 rounded-lg overflow-hidden shadow-sm">
                    <img src="{{ asset('uploads/' . $product->product_image) }}" 
                         alt="Product Image" 
                         class="w-full h-full object-cover">
                </div>
            </div>

            <!-- Product Description -->
            <div class="text-gray-700 text-lg leading-relaxed">
                {{ $product->product_description }}
            </div>
        </div>

        <!-- Right Column: Details & Cart -->
        <div class="bg-white rounded-xl shadow-md p-6 border border-gray-200 flex flex-col">
            <div class="overflow-auto">
                <h1 class="text-3xl sm:text-4xl font-extrabold text-gray-900 mb-4">{{ $product->product_name }}</h1>

                @if($product->product_unit === "pcs")
                    <p class="text-xl sm:text-2xl text-gray-800 mb-2">Price per piece: <span class="font-semibold">₱{{ $product->product_price }}</span></p>
                @else
                    <p class="text-xl sm:text-2xl text-gray-800 mb-2">Price per kilogram: <span class="font-semibold">₱{{ $product->product_price }}</span></p>
                @endif

                <p class="text-lg text-gray-700 mb-2">Freshness Status: <span class="font-medium">{{ $product->product_freshness }}</span></p>

                <!-- Store Info -->
                <div class="mt-4">
                    <p class="text-lg font-medium text-gray-800">Store: {{ optional($product->store)->store_name ?? 'No Store' }}</p>
                    <p class="text-gray-500 text-sm">{{ optional($product->store)->store_address ?? '' }}</p>
                </div>
            </div>

            <!-- Sticky Add to Cart Button -->
            <div class="mt-6 sticky bottom-4">
                <!-- Add to Cart Button -->
<!-- Add to Cart Modal Trigger -->
<div x-data="{ open: false, quantity: 1 }">
    <button @click="open = true"
        style="background-color:#16a34a; color:white; font-weight:600;"
        class="w-full rounded-lg text-lg sm:text-xl py-3 hover:bg-green-600 transition-all duration-200">
        Add to Cart
    </button>

    <!-- Modal -->
    <div x-show="open" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
        <div @click.away="open = false" class="bg-white rounded-lg p-6 w-80 sm:w-96 shadow-lg">
            <h2 class="text-xl font-bold mb-4">Add to Cart</h2>
            <p class="mb-2">Available Quantity: <span class="font-semibold">{{ $product->product_qty }}</span></p>
            
            <form action="{{ route('cart.add') }}" method="POST">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">

                <div class="mb-4">
                    <label for="quantity" class="block mb-1 font-medium">Quantity:</label>
                    <input type="number" 
                           id="quantity" 
                           name="quantity" 
                           x-model.number="quantity"
                           :max="{{ $product->product_qty }}" 
                           min="1"
                           class="w-full border border-gray-300 rounded-lg p-2"
                           required>
                </div>

                <div class="flex justify-end gap-2">
                    <button type="button" @click="open = false"
                            class="px-4 py-2 rounded-lg bg-gray-300 hover:bg-gray-400 transition">Cancel</button>
                   <button type="submit"
            style="background-color:#16a34a; color:white; font-weight:600;"
            class="w-full rounded-lg text-lg sm:text-xl py-3 hover:bg-green-600 transition-all duration-200">
            Add to Cart
        </button>
                </div>
            </form>
        </div>
    </div>
</div>
            </div>
        </div>

    </div>
</x-userLayout>