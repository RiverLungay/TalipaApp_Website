<x-layout>
<div class="max-w-7xl mx-auto px-6 py-8" x-data="{ showModal: false, selectedUser: {} }">

    <h1 class="text-3xl font-bold mb-6 text-gray-800">Users Management</h1>

    <!-- Table Card -->
    <div class="-mx-6 overflow-x-auto">
        <div class="inline-block min-w-full bg-white shadow-lg rounded-2xl border border-gray-100">
            <table class="w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Name</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Username</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Email</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Role</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Joined</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-100">
                    @foreach ($users as $user)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 text-sm font-semibold text-gray-800">{{ $user->f_name }} {{ $user->l_name }}</td>
                            <td class="px-6 py-4 text-sm text-gray-700">{{ $user->username }}</td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $user->email }}</td>
                            <td class="px-6 py-4 text-sm">
                                @if($user->is_admin)
                                    <span class="text-red-600 font-semibold">Admin</span>
                                @elseif($user->is_seller)
                                    <span class="text-blue-600 font-semibold">Seller</span>
                                @else
                                    <span class="text-gray-600">Customer</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">{{ $user->created_at->format('M d, Y') }}</td>
                            <td class="px-6 py-4 text-right">
                                <button 
                                    @click="selectedUser = {
                                        id: {{ $user->id }},
                                        f_name: '{{ $user->f_name }}',
                                        l_name: '{{ $user->l_name }}',
                                        phone_number: '{{ $user->phone_number ?? '' }}',
                                        address_line_1: '{{ $user->address_line_1 ?? '' }}',
                                        address_line_2: '{{ $user->address_line_2 ?? '' }}',
                                        city: '{{ $user->city ?? '' }}',
                                        state: '{{ $user->state ?? '' }}',
                                        postal_code: '{{ $user->postal_code ?? '' }}',
                                        country: '{{ $user->country ?? '' }}'
                                    }; showModal = true"
                                    class="px-4 py-2 text-xs font-medium rounded-lg bg-green-600 text-white hover:bg-green-700 shadow-sm transition">
                                    Edit
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
 
<div class="-mx-6 mt-6 overflow-x-auto">
    <div class="inline-block min-w-full">
        <div class="flex justify-end">
            {{ $users->links('vendor.pagination.tailwind') }}
        </div>
    </div>
</div>
</div>
    <!-- Edit Modal -->
    <div x-show="showModal" x-cloak
        class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
        x-transition>
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-2xl p-6 relative" @click.away="showModal = false">
            <h2 class="text-lg font-semibold mb-4 text-gray-800">Edit User Information</h2>

            <form id="editForm" method="POST" class="space-y-5">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1">First Name</label>
                        <input type="text" name="f_name" id="f_name"
                            class="w-full border border-gray-300 rounded-sm px-3 py-2 text-sm focus:ring-1 focus:ring-green-600 focus:border-green-600">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1">Last Name</label>
                        <input type="text" name="l_name" id="l_name"
                            class="w-full border border-gray-300 rounded-sm px-3 py-2 text-sm focus:ring-1 focus:ring-green-600 focus:border-green-600">
                    </div>
                    <div class="col-span-2">
                        <label class="block text-sm font-medium text-gray-600 mb-1">Phone Number</label>
                        <input type="text" name="phone_number" id="phone_number"
                            class="w-full border border-gray-300 rounded-sm px-3 py-2 text-sm focus:ring-1 focus:ring-green-600 focus:border-green-600">
                    </div>
                    <div class="col-span-2">
                        <label class="block text-sm font-medium text-gray-600 mb-1">Address Line 1</label>
                        <input type="text" name="address_line_1" id="address_line_1"
                            class="w-full border border-gray-300 rounded-sm px-3 py-2 text-sm focus:ring-1 focus:ring-green-600 focus:border-green-600">
                    </div>
                    <div class="col-span-2">
                        <label class="block text-sm font-medium text-gray-600 mb-1">Address Line 2</label>
                        <input type="text" name="address_line_2" id="address_line_2"
                            class="w-full border border-gray-300 rounded-sm px-3 py-2 text-sm focus:ring-1 focus:ring-green-600 focus:border-green-600">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1">City</label>
                        <input type="text" name="city" id="city"
                            class="w-full border border-gray-300 rounded-sm px-3 py-2 text-sm focus:ring-1 focus:ring-green-600 focus:border-green-600">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1">State</label>
                        <input type="text" name="state" id="state"
                            class="w-full border border-gray-300 rounded-sm px-3 py-2 text-sm focus:ring-1 focus:ring-green-600 focus:border-green-600">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1">Postal Code</label>
                        <input type="text" name="postal_code" id="postal_code"
                            class="w-full border border-gray-300 rounded-sm px-3 py-2 text-sm focus:ring-1 focus:ring-green-600 focus:border-green-600">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-600 mb-1">Country</label>
                        <input type="text" name="country" id="country"
                            class="w-full border border-gray-300 rounded-sm px-3 py-2 text-sm focus:ring-1 focus:ring-green-600 focus:border-green-600">
                    </div>
                </div>

                <div class="flex justify-end gap-4 mt-6 pt-4 border-t border-gray-200">
                    <button type="button" @click="showModal = false"
                        class="px-5 py-2 border border-gray-300 text-gray-700 text-sm font-medium rounded-sm hover:bg-gray-100 transition">
                        Cancel
                    </button>
                    <button type="submit"
                        class="px-6 py-2 bg-green-600 text-white text-sm font-semibold rounded-sm hover:bg-green-700 shadow-md transition">
                        Update User
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const users = @json($users->items());

        function openModal(id) {
            const user = users.find(u => u.id === id);

            document.getElementById('f_name').value = user.f_name ?? '';
            document.getElementById('l_name').value = user.l_name ?? '';
            document.getElementById('phone_number').value = user.phone_number ?? '';
            document.getElementById('address_line_1').value = user.address_line_1 ?? '';
            document.getElementById('address_line_2').value = user.address_line_2 ?? '';
            document.getElementById('city').value = user.city ?? '';
            document.getElementById('state').value = user.state ?? '';
            document.getElementById('postal_code').value = user.postal_code ?? '';
            document.getElementById('country').value = user.country ?? '';

            document.getElementById('editForm').action = `/admin/users/${id}`;

            document.getElementById('editModal').classList.remove('hidden');
            document.getElementById('editModal').classList.add('flex');
        }

        function closeModal() {
            document.getElementById('editModal').classList.add('hidden');
        }
    </script>
</div>
</x-layout>