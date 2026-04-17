<x-layout>
<div class="max-w-7xl mx-auto px-6 py-8" x-data="{ showModal: false, selectedStore: {} }">

    <!-- Table Card -->
    <div class="bg-white shadow-lg rounded-2xl overflow-x-auto border border-gray-100">
        <table class="w-full divide-y divide-gray-200">
            <!-- Table Header -->
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Store</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Seller</th>
                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Location</th>
                    <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                    <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>

            <!-- Table Body -->
            <tbody class="bg-white divide-y divide-gray-100">
                @forelse($stores as $store)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-4 py-2">
                            <div class="text-sm font-semibold text-gray-800">{{ $store->store_name }}</div>
                            <div class="text-xs text-gray-500">{{ $store->email }}</div>
                        </td>
                        <td class="px-4 py-2 text-sm text-gray-700">{{ $store->seller->username ?? 'N/A' }}</td>
                        <td class="px-4 py-2 text-sm text-gray-600">
                            {{ $store->city }}, {{ $store->state }}
                            <div class="text-xs text-gray-400">{{ $store->postal_code }}</div>
                        </td>
                        <td class="px-4 py-2 text-center space-x-1">
                            @if($store->is_approved)
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700">Approved</span>
                            @else
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-700">Pending</span>
                            @endif
                            @if($store->store_open)
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-700">Open</span>
                            @else
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-700">Closed</span>
                            @endif
                        </td>
                        <td class="px-4 py-2 text-center space-x-1">
                            <!-- Modal Button -->
                            <button 
                                @click="selectedStore = {
                                    id: {{ $store->id }},
                                    name: '{{ $store->store_name }}',
                                    email: '{{ $store->email }}',
                                    seller: '{{ $store->seller->username ?? 'N/A' }}',
                                    city: '{{ $store->city }}',
                                    state: '{{ $store->state }}',
                                    postal: '{{ $store->postal_code }}',
                                    approved: {{ $store->is_approved ? 'true' : 'false' }},
                                    open: {{ $store->store_open ? 'true' : 'false' }}
                                }; showModal = true"
                                class="px-3 py-1 text-xs font-medium rounded-lg bg-gray-100 text-gray-700 hover:bg-gray-200">
                                View Details
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center text-gray-500">No stores found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $stores->links() }}
    </div>

    <!-- Modal -->
    <div x-show="showModal" x-cloak
        class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
        x-transition>
        <div class="bg-white rounded-2xl shadow-xl w-96 p-6 relative" @click.away="showModal = false">
            <h2 class="text-lg font-semibold mb-4 text-gray-800">Store Details</h2>

            <p><strong>ID:</strong> <span x-text="selectedStore.id"></span></p>
            <p><strong>Name:</strong> <span x-text="selectedStore.name"></span></p>
            <p><strong>Email:</strong> <span x-text="selectedStore.email"></span></p>
            <p><strong>Seller:</strong> <span x-text="selectedStore.seller"></span></p>
            <p><strong>Address:</strong> <span x-text="selectedStore.city + ', ' + selectedStore.state + ' ' + selectedStore.postal"></span></p>
            <p><strong>Approved:</strong> <span x-text="selectedStore.approved ? 'Yes' : 'No'"></span></p>
            <p><strong>Open:</strong> <span x-text="selectedStore.open ? 'Yes' : 'No'"></span></p>

            <div class="mt-4 text-right">
                <button @click="showModal = false" class="px-4 py-2 rounded-lg bg-gray-200 hover:bg-gray-300">
                    Close
                </button>
            </div>
        </div>
    </div>

</div>
</x-layout>