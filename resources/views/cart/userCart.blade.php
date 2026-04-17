<x-userLayout>
@if(session('success'))
<div class="bg-green-200 text-black px-4 py-2 rounded mb-3">
    {{ session('success') }}
</div>
@endif



 <div class="w-[95%] sm:w-[80%] mx-auto">

    <h2 class="text-xl font-bold text-gray-800 mb-3">
        🛒 Cart
    </h2>
     
   
   <div class="w-[95%] sm:w-[80%] mx-auto mt-6">
        @if($cartItems->count() > 0)

        <div class="overflow-x-auto bg-white shadow rounded-lg">
            <table class="w-full text-sm text-left border-collapse">
                
                {{-- Header --}}
                <thead class="bg-green-600 text-white">
                    <tr>
                        <th class="p-3">Product</th>
                        <th class="p-3 text-center">Price</th>
                        <th class="p-3 text-center">Quantity</th>
                         <th class="p-3 text-center">Stock</th>
                        <th class="p-3 text-center">Total</th>
                        <th class="p-3 text-center">Price Change</th>
                        <th class="p-3 text-center">Action</th>
                    </tr>
                </thead>

              @php
    $grouped = $cartItems->groupBy(fn($item) => $item->product->store->id ?? 0);
@endphp

<tbody>
@foreach($grouped as $storeId => $items)

    @php $store = $items->first()->product->store; @endphp

    {{-- 🟢 STORE HEADER ROW --}}
    <tr class="bg-green-100">
        <td colspan="7" class="p-3 font-semibold">
            🏪 {{ $store->store_name ?? 'Unknown Store' }}
        </td>
    </tr>

    {{-- PRODUCTS UNDER STORE --}}
    @foreach($items as $cartItem)
        @if($cartItem->product)
        <tr class="border-b hover:bg-gray-50 product-row"
            data-id="{{ $cartItem->id }}"
            data-lat="{{ $cartItem->product->store->latitude ?? '' }}"
            data-lng="{{ $cartItem->product->store->longitude ?? '' }}">

            {{-- Product --}}
            <td class="p-3">
                <div class="flex items-center gap-3">
                    
                    {{-- ✅ FIXED IMAGE --}}
                    @if ($cartItem->product->product_image)
                        <img src="/uploads/{{ $cartItem->product->product_image }}"
                             class="w-16 h-16 object-cover rounded border">
                    @endif

                    <span class="font-medium">
                        {{ $cartItem->product->product_name }}
                    </span>
                </div>
            </td>

            {{-- Price --}}
            <td class="p-3 text-center">
                ₱{{ number_format($cartItem->product->product_price, 2) }}
            </td>

            {{-- Quantity --}}
            <td class="p-3 text-center">
                <input type="number"
                       min="1"
                       max="{{ $cartItem->product->product_qty }}"
                       value="{{ $cartItem->quantity }}"
                       class="qty-input border w-16 text-center rounded">
            </td>
            
            
             {{-- stock --}}
            <td class="p-3 text-center font-medium ">
                {{$cartItem->product->product_qty ?? 0 }}
            </td>

            {{-- Total --}}
            <td class="p-3 text-center font-medium total-price">
                ₱{{ number_format(($cartItem->product->product_price ?? 0) * $cartItem->quantity, 2) }}
            </td>

         <td class="p-3 text-center font-medium total-price">
                @php
    $priceChange = $cartItem->product->price_change;
    $dateChange = $cartItem->product->date_change_price;

    $daysRemaining = null;

    if ($dateChange) {
        $daysRemaining = (int) max(
            \Carbon\Carbon::now()->diffInDays(
                \Carbon\Carbon::parse($dateChange),
                false
            ),
            0
        );
    }
@endphp

@if($priceChange || $dateChange)
    ₱{{ number_format($priceChange, 2) ?? 'N/A' }}
    in 
    @if($daysRemaining !== null)
        {{ $daysRemaining }} {{ $daysRemaining == 1 ? 'day' : 'days' }}
    @else
        N/A
    @endif
@else
    N/A
@endif

            </td>

                   <td class="p-3 text-center flex justify-center gap-2">
    {{-- Remove Button --}}
    <button class="delete-btn bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">
        Remove
    </button>
    <button
    class="pickup-btn px-3 py-1 rounded text-white transition-colors duration-200
        {{ $cartItem->product->is_available 
            ? 'bg-blue-600 hover:bg-blue-700 cursor-pointer' 
            : 'bg-red-500 cursor-not-allowed' }}"
    {{ $cartItem->product->is_available ? '' : 'disabled' }}>
    {{ $cartItem->product->is_available ? 'Pick-Up' : 'Not Available' }}
</button>


</td>
        </tr>
        @endif
    @endforeach

@endforeach
</tbody>
            </table>
        </div>


        @else
        <div class="flex flex-col items-center justify-center h-[60vh] text-center">
            <h1 class="text-xl font-semibold text-gray-700">
                Your cart is empty 🛒
            </h1>
            <p class="text-gray-500 mt-2">
                Start adding items to see them here.
            </p>
        </div>
        @endif

    </div>
    
    
    

    
    
   <div class="w-[95%] sm:w-[80%] mx-auto mt-6">

    <h2 class="text-xl font-bold text-gray-800 mb-3">
        📦 Ready to Pick-Up
    </h2>
     

        @if($pickItems->count() > 0)

        <div class="overflow-x-auto bg-white shadow rounded-lg">
            <table class="w-full text-sm text-left border-collapse">
                
                {{-- Header --}}
                <thead class="bg-green-600 text-white">
                    <tr>
                        <th class="p-3">Product</th>
                        <th class="p-3 text-center">Price</th>
                        <th class="p-3 text-center">Quantity</th>
                        <th class="p-3 text-center">Total</th>
                        <th class="p-3 text-center">Status</th>
                        <th class="p-3 text-center">Time Left</th>
                        <th class="p-3 text-center">Price Change</th>
                        <th class="p-3 text-center">Action</th>
                    </tr>
                </thead>

              @php
    $grouped = $pickItems->groupBy(fn($item) => $item->product->store->id ?? 0);
@endphp

<tbody>
@foreach($grouped as $storeId => $items)

    @php $store = $items->first()->product->store; @endphp

    {{-- 🟢 STORE HEADER ROW --}}
    <tr class="bg-green-100">
        <td colspan="8" class="p-3 font-semibold">
            🏪 {{ $store->store_name ?? 'Unknown Store' }}
        </td>
    </tr>

    {{-- PRODUCTS UNDER STORE --}}
    @foreach($items as $cartItem)
        @if($cartItem->product)
        <tr class="border-b hover:bg-gray-50 product-row"
            data-id="{{ $cartItem->id }}"
            data-lat="{{ $cartItem->product->store->latitude ?? '' }}"
            data-lng="{{ $cartItem->product->store->longitude ?? '' }}">

            {{-- Product --}}
            <td class="p-3">
                <div class="flex items-center gap-3">
                    
                    {{-- ✅ FIXED IMAGE --}}
                    @if ($cartItem->product->product_image)
                        <img src="/uploads/{{ $cartItem->product->product_image }}"
                             class="w-16 h-16 object-cover rounded border">
                    @endif

                    <span class="font-medium">
                        {{ $cartItem->product->product_name }}
                    </span>
                </div>
            </td>

            {{-- Price --}}
            <td class="p-3 text-center">
                ₱{{ number_format($cartItem->product->product_price, 2) }}
            </td>

            {{-- Quantity --}}
            <td class="p-3 text-center">
                <input type="number"
                       min="1"
                       max="{{ $cartItem->product->product_qty }}"
                       value="{{ $cartItem->quantity }}"
                       class="qty-input border w-16 text-center rounded">
            </td>
           

            {{-- Total --}}
            <td class="p-3 text-center font-medium total-price">
                ₱{{ number_format(($cartItem->product->product_price ?? 0) * $cartItem->quantity, 2) }}
            </td>

           {{-- Status --}}
<td class="p-3 text-center">
    @if($cartItem->prepared)
        <span style="background-color: #16a34a; color: white;" class="px-2 py-1 rounded text-xs">
            Prepared
        </span>
    @else
        <span style="background-color: #f97316; color: white;" class="px-2 py-1 rounded text-xs">
            Not Prepared
        </span>
    @endif
</td>

<td class="p-3 text-center">
    @if($cartItem->ready_for_pickup_at)
        <span class="time-left" data-ready="{{ $cartItem->ready_for_pickup_at }}">
            Calculating...
        </span>
    @else
        N/A
    @endif
</td>

 <td class="p-3 text-center font-medium total-price">
                @php
    $priceChange = $cartItem->product->price_change;
    $dateChange = $cartItem->product->date_change_price;

    $daysRemaining = null;

    if ($dateChange) {
        $daysRemaining = (int) max(
            \Carbon\Carbon::now()->diffInDays(
                \Carbon\Carbon::parse($dateChange),
                false
            ),
            0
        );
    }
@endphp

@if($priceChange || $dateChange)
    ₱{{ number_format($priceChange, 2) ?? 'N/A' }}
    in 
    @if($daysRemaining !== null)
        {{ $daysRemaining }} {{ $daysRemaining == 1 ? 'day' : 'days' }}
    @else
        N/A
    @endif
@else
    N/A
@endif

            </td>

                   <td class="p-3 text-center flex justify-center gap-2">
    {{-- Remove Button --}}
    <button class="cancel-btn bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">
        Cancel
    </button>

   
</td>
        </tr>
        @endif
    @endforeach

@endforeach
</tbody>
            </table>
        </div>


        @else
        <div class="flex flex-col items-center justify-center h-[60vh] text-center">
            <h1 class="text-xl font-semibold text-gray-700">
                Your Ready to Pick-up Items are empty 🛒
            </h1>
            <p class="text-gray-500 mt-2">
                Start adding items to see them here.
            </p>
        </div>
        @endif

    </div>
</div>

<div class="max-w-md mx-auto my-2 mt-5">
    


</div>
 <!-- Map -->
 <div class="flex justify-center items-center m-10">
    <div id="map" style="height: 500px; width: 75%;" class="rounded-lg my-4"></div>
<script>
    
    let token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    var map = L.map('map').setView([12.8797, 121.7740], 6);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '© OpenStreetMap'
    }).addTo(map);

    // ✅ User marker setup
    var userMarker = null;
    var userLat = sessionStorage.getItem('userLat') ? parseFloat(sessionStorage.getItem('userLat')) : null;
    var userLng = sessionStorage.getItem('userLng') ? parseFloat(sessionStorage.getItem('userLng')) : null;

    function requestUserLocation(callback) {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {
                userLat = position.coords.latitude;
                userLng = position.coords.longitude;

                sessionStorage.setItem('userLat', userLat);
                sessionStorage.setItem('userLng', userLng);

                if (!userMarker) {
                    userMarker = L.marker([userLat, userLng], {
                        icon: L.icon({
                            iconUrl: "https://maps.google.com/mapfiles/ms/icons/green-dot.png",
                            iconSize: [32, 32]
                        })
                    }).addTo(map).bindPopup("📍 You are here").openPopup();
                } else {
                    userMarker.setLatLng([userLat, userLng]);
                }

                map.setView([userLat, userLng], 13);
                if (callback) callback();
            }, function() {
                alert("Geolocation blocked or unavailable.");
            });
        }
    }

    if (userLat && userLng) {
        userMarker = L.marker([userLat, userLng], {
            icon: L.icon({
                iconUrl: "https://maps.google.com/mapfiles/ms/icons/green-dot.png",
                iconSize: [32, 32]
            })
        }).addTo(map).bindPopup("📍 You are here").openPopup();
        map.setView([userLat, userLng], 13);
    } else {
        requestUserLocation();
    }

    // ✅ Polyline for route
    var routeLine = null;

  // ✅ Marker for destination
var destinationMarker = null;

// Function to get shortest path using OSRM
function showRoute(destLat, destLng) {
    if (!userLat || !userLng) {
        requestUserLocation(function() {
            showRoute(destLat, destLng);
        });
        return;
    }

    var url = `https://router.project-osrm.org/route/v1/driving/${userLng},${userLat};${destLng},${destLat}?overview=full&geometries=geojson`;

    fetch(url)
        .then(response => response.json())
        .then(data => {
            if (data.routes && data.routes.length > 0) {
                var coords = data.routes[0].geometry.coordinates.map(c => [c[1], c[0]]);

                
                if (routeLine) {
                    map.removeLayer(routeLine);
                }

               
                routeLine = L.polyline(coords, { color: 'blue', weight: 5 }).addTo(map);


                if (destinationMarker) {
                    map.removeLayer(destinationMarker);
                }
                destinationMarker = L.marker([destLat, destLng], {
                    icon: L.icon({
                        iconUrl: "https://maps.google.com/mapfiles/ms/icons/red-dot.png",
                        iconSize: [32, 32]
                    })
                }).addTo(map).bindPopup("📍 Destination").openPopup();

               
                map.fitBounds(routeLine.getBounds());
            } else {
                alert("No route found.");
            }
        })
        .catch(err => console.error(err));
}



  document.querySelectorAll('.product-row').forEach(row => {
    row.addEventListener('click', function(e) {

        // ❌ Prevent click when interacting with inputs/buttons
        if (e.target.tagName === "INPUT" || e.target.tagName === "BUTTON") return;

        var lat = this.getAttribute('data-lat');
        var lng = this.getAttribute('data-lng');

        if (lat && lng) {
            showRoute(lat, lng);
        } else {
            alert("This product does not have location data.");
        }
    });
});











//Updating or Deleting Cart

document.addEventListener("DOMContentLoaded", function () {
    let token = document.querySelector('meta[name="csrf-token"]').getAttribute("content");

    // Handle quantity change
    document.querySelectorAll(".qty-input").forEach(input => {
        input.addEventListener("change", function () {
            let parent = this.closest(".product-row")
            let id = parent.dataset.id;
            let qty = this.value;

            fetch(`/cart/update/${id}`, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": token
                },
                body: JSON.stringify({ quantity: qty })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    parent.querySelector(".total-price").textContent = "Total: ₱" + data.total.toFixed(2);
                }
            });
        });
    });

    // Handle delete
    document.querySelectorAll(".delete-btn").forEach(btn => {
        btn.addEventListener("click", function () {
            if (!confirm("Remove this item from cart?")) return;

            let parent = this.closest(".product-row")
            let id = parent.dataset.id;

            fetch(`/cart/delete/${id}`, {
                method: "DELETE",
                headers: {
                    "X-CSRF-TOKEN": token
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    parent.remove();
                }
            });
        });
    });
});

// Handle Pick-Up
document.querySelectorAll(".pickup-btn").forEach(btn => {
    btn.addEventListener("click", function () {
        if (!confirm("Mark this item for pick-up?")) return;

        let parent = this.closest(".product-row");
        let id = parent.dataset.id;

        fetch("{{ url('/cart/pickup') }}/" + id, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": token
            },
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                alert("Item marked for pick-up!");
                // ✅ Refresh the page instead of removing the row
                location.reload();
            } else {
                alert(data.message || "Failed to mark item for pick-up.");
            }
        });
    });
});







// Handle Cancel
document.querySelectorAll(".cancel-btn").forEach(btn => {
    btn.addEventListener("click", function () {
        if (!confirm("Cancel this pick-up?")) return;

        let parent = this.closest(".product-row");
        let id = parent.dataset.id;

        fetch("{{ url('/cart/cancel') }}/" + id, { method: "POST", headers: { "X-CSRF-TOKEN": token } })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                alert("Pick-up canceled!");
                location.reload(); // refresh to move item back to cart
            } else {
                alert(data.message || "Failed to cancel pick-up.");
            }
        });
    });
});











function updateTimeLeft() {
    document.querySelectorAll('.time-left').forEach(el => {
        let readyAt = el.dataset.ready; // timestamp from Blade
        let readyDate = new Date(readyAt);
        let now = new Date();

        // 24 hours from ready
        let expireDate = new Date(readyDate.getTime() + 24 * 60 * 60 * 1000);


        let diff = expireDate - now;

        if (diff <= 0) {
            el.textContent = "Expired";
            el.style.color = "red";

            // ✅ Automatically cancel pick-up if expired
            let parentRow = el.closest('.product-row');
            let id = parentRow.dataset.id;

            fetch("{{ url('/cart/cancel') }}/" + id, {
                method: "POST",
                headers: {
                    "X-CSRF-TOKEN": token
                },
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    // Optionally remove the row from table or reload
                    parentRow.remove();
                } else {
                    console.error("Failed to cancel pick-up automatically:", data.message);
                }
            });
        } else {
            let hours = Math.floor(diff / (1000 * 60 * 60));
            let minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
            let seconds = Math.floor((diff % (1000 * 60)) / 1000);

            el.textContent = `${hours}h ${minutes}m ${seconds}s`;
        }
    });
}

// Update every second
setInterval(updateTimeLeft, 1000);
updateTimeLeft();

</script>










</x-userLayout>