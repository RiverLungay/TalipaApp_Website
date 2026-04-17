<x-userLayout>

<div class="w-full max-w-full mx-auto p-6">

    <h2 class="text-2xl font-bold mb-4">Seller Orders</h2>

    {{-- Filter Buttons --}}
    <div class="mb-6 flex gap-2">
        @foreach(['all','prepared','pending','cancelled'] as $f)
            <a href="{{ route('seller.orders.page', ['filter' => $f]) }}"
               class="px-4 py-2 rounded-lg {{ ($filter ?? 'all') === $f ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-800' }}">
               {{ ucfirst($f) }}
            </a>
        @endforeach
    </div>

    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white shadow-md rounded-lg overflow-x-auto w-full">
        <table class="w-full divide-y divide-gray-200">

            <thead class="bg-gray-100">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Buyer</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Product</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Quantity</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Status</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Time Left</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Action</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-200">
                @forelse($orders->groupBy('user_id') as $userId => $userOrders)
                    {{-- Buyer Header Row --}}
                    <tr class="bg-gray-50">
                        <td colspan="6" class="px-6 py-3 font-semibold text-gray-700">
                            Buyer: {{ optional($userOrders->first()->user)->username ?? 'Unknown' }}
                        </td>
                    </tr>

                    @foreach($userOrders as $order)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-4 text-sm text-gray-800"></td> {{-- buyer already in header --}}

                            <td class="px-6 py-4 text-sm text-gray-800">
                                {{ optional($order->product)->product_name ?? 'Product deleted' }}
                            </td>

                            <td class="px-6 py-4 text-sm text-gray-800">
                                {{ $order->quantity }}
                            </td>

                            <td class="px-6 py-4 text-sm text-gray-800">
                                @if($order->cancel)
                                    <span class="px-3 py-1 text-xs font-semibold text-red-700 bg-red-100 rounded-full">
                                        Cancelled
                                    </span>
                                @elseif($order->prepared)
                                    <span class="px-3 py-1 text-xs font-semibold text-green-700 bg-green-100 rounded-full">
                                        Prepared
                                    </span>
                                @else
                                    <span class="px-3 py-1 text-xs font-semibold text-yellow-700 bg-yellow-100 rounded-full">
                                        Pending
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-800">
    @if($order->ready_for_pickup_at && !$order->cancel)
        <span class="time-left" data-ready="{{ $order->ready_for_pickup_at }}">
            Calculating...
        </span>
    @else
        N/A
    @endif
</td>


                            <td class="px-6 py-4">
    @if(!$order->cancel)
        @if(!$order->prepared)
            {{-- Mark Prepared / Undo Prepared --}}
            <form method="POST" action="{{ route('seller.orders.toggle', $order->id) }}">
                @csrf
                <button type="submit"
                    class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg shadow hover:bg-blue-700 transition">
                    Mark Prepared
                </button>
            </form>
        @else
            {{-- Undo Prepared --}}
            <form method="POST" action="{{ route('seller.orders.toggle', $order->id) }}">
                @csrf
                <button type="submit"
                    class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-lg shadow hover:bg-red-700 transition">
                    Undo Prepared
                </button>
            </form>

            {{-- Received Button --}}
            <form method="POST" action="{{ route('seller.orders.received', $order->id) }}" class="mt-1">
                @csrf
                <button type="submit"
                    class="px-4 py-2 text-sm font-medium text-white bg-green-600 rounded-lg shadow hover:bg-green-700 transition">
                    Received
                </button>
            </form>
        @endif
    @else
        <span class="text-gray-500 text-sm">No actions</span>
    @endif
</td>
                        </tr>
                    @endforeach
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-6 text-center text-gray-500">
                            No orders found
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

</div>




</x-userLayout>




<script>
function updateSellerTimeLeft() {
    document.querySelectorAll('.time-left').forEach(el => {
        let readyAt = el.dataset.ready;
        let readyDate = new Date(readyAt);
        let now = new Date();

        // Expire 24h after ready
        let expireDate = new Date(readyDate.getTime() + 24*60*60*1000);
        let diff = expireDate - now;

        if(diff <= 0){
            el.textContent = "Expired";
            el.style.color = "red";

            // Call cancel API automatically
            let orderRow = el.closest('tr');
            let orderId = orderRow.dataset.id;
            if(orderId && !orderRow.dataset.cancelCalled){
                orderRow.dataset.cancelCalled = true; // prevent multiple calls
                fetch(`/seller/orders/cancel/${orderId}`, {
                    method: "POST",
                    headers: {
                        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        "Content-Type": "application/json"
                    }
                }).then(res => res.json())
                  .then(data => {
                      if(data.success){
                          orderRow.querySelector('td:last-child').innerHTML = '<span class="text-gray-500 text-sm">No actions</span>';
                      }
                  });
            }
        } else {
            let hours = Math.floor(diff / (1000*60*60));
            let minutes = Math.floor((diff % (1000*60*60)) / (1000*60));
            let seconds = Math.floor((diff % (1000*60)) / 1000);

            el.textContent = `${hours}h ${minutes}m ${seconds}s`;
        }
    });
}

// Update every second
setInterval(updateSellerTimeLeft, 1000);
updateSellerTimeLeft();
</script>
