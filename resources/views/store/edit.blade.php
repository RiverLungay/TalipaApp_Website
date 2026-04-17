<x-userLayout>

<div class="min-h-screen bg-gray-50 py-10 px-4">
    <div class="max-w-4xl mx-auto">

        {{-- Card --}}
        <div class="bg-white rounded-2xl shadow-lg p-6 sm:p-8">

            {{-- Header --}}
            <div class="mb-6">
                <h2 class="text-2xl font-bold text-gray-800">
                    Edit Store Information
                </h2>
                <p class="text-sm text-gray-500">
                    Update your store details and location
                </p>
            </div>

            {{-- Form --}}
            <form action="{{ route('store.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

                    @php
                        $inputClass = "w-full rounded-lg border border-gray-300 bg-gray-50 px-4 py-2.5
                                       text-sm text-gray-900 focus:border-green-500
                                       focus:ring-2 focus:ring-green-200 transition";
                        $labelClass = "block mb-1 text-sm font-medium text-gray-700";
                    @endphp

                    <div>
                        <label class="{{ $labelClass }}">Store Name</label>
                        <input type="text" name="store_name"
                               value="{{ old('store_name', $store->store_name) }}"
                               class="{{ $inputClass }}" required>
                        @error('store_name')
                    <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{$message}}</p>
                    @enderror
                    </div>

                    <div>
                        <label class="{{ $labelClass }}">Phone Number</label>
                        <input type="text" name="store_phoneNumber"
                               value="{{ old('store_phoneNumber', $store->phone_number) }}"
                               class="{{ $inputClass }}">
                    @error('store_phoneNumber')
                    <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{$message}}</p>
                    @enderror
                    </div>

                    <div>
                        <label class="{{ $labelClass }}">Email</label>
                        <input type="email" name="store_email"
                               value="{{ old('store_email', $store->email) }}"
                               class="{{ $inputClass }}" required>
                               @error('store_email')
                    <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{$message}}</p>
                    @enderror
                    </div>

                    <div>
                        <label class="{{ $labelClass }}">Address</label>
                        <input type="text" name="store_address"
                               value="{{ old('store_address', $store->store_address) }}"
                               class="{{ $inputClass }}" >
                               @error('store_address')
                    <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{$message}}</p>
                    @enderror
                    </div>

                    <div>
                        <label class="{{ $labelClass }}">Postal Code</label>
                        <input type="text" name="store_postalCode"
                               value="{{ old('store_postalCode', $store->postal_code) }}"
                               class="{{ $inputClass }}" >
                        @error('store_postalCode')
                    <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{$message}}</p>
                    @enderror
                    </div>

                    <div>
                        <label class="{{ $labelClass }}">City</label>
                        <input type="text" name="store_city"
                               value="{{ old('store_city', $store->city) }}"
                               class="{{ $inputClass }}" >
                        @error('store_city')
                    <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{$message}}</p>
                    @enderror
                    </div>

                    <div>
                        <label class="{{ $labelClass }}">State</label>
                        <input type="text" name="store_state"
                               value="{{ old('store_state', $store->state) }}"
                               class="{{ $inputClass }}" >
                        @error('store_state')
                    <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{$message}}</p>
                    @enderror
                    </div>

                    <div>
                        <label class="{{ $labelClass }}">Latitude</label>
                        <input type="text" id="latitude" name="latitude"
                               value="{{ old('latitude', $store->latitude) }}"
                               class="{{ $inputClass }}" required>
                               @error('latitude')
                    <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{$message}}</p>
                    @enderror
                    </div>

                    <div>
                        <label class="{{ $labelClass }}">Longitude</label>
                        <input type="text" id="longitude" name="longitude"
                               value="{{ old('longitude', $store->longitude) }}"
                               class="{{ $inputClass }}" required>
                               @error('longitude')
                    <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{$message}}</p>
                    @enderror
                    </div>

                    {{-- Submit --}}
                    <div class="sm:col-span-2 pt-4">
                        <button type="submit"
                                class="w-full flex items-center justify-center gap-2
                                       rounded-xl bg-green-600 px-6 py-3
                                       text-sm font-semibold text-white
                                       hover:bg-green-700 focus:outline-none
                                       focus:ring-4 focus:ring-green-300
                                       transition">
                            Update Store
                        </button>
                    </div>

                </div>
            </form>
        </div>

        {{-- Map --}}
        <div class="mt-6 bg-white rounded-2xl shadow-lg overflow-hidden">
            <div class="px-6 py-4 border-b">
                <h3 class="font-semibold text-gray-800">
                    Store Location
                </h3>
                <p class="text-sm text-gray-500">
                    Click on the map to update coordinates
                </p>
            </div>
    <div id="map" style="height:400px;width:100%;"></div>



<script>

const resetButton=document.getElementById("reset");

const resetName=document.getElementById("product_name");
const resetPrice=document.getElementById("product_price");
const resetQty=document.getElementById("product_qty");
const resetDate=document.getElementById("harvest_date");
const resetImage=document.getElementById("product_image");
  resetButton.addEventListener('click',()=>{
   
  
resetName.value="";
resetPrice.value="";
resetQty.value="";
resetDate.value="";
resetImage.value="";

  });

</script>


<style>
  #map { height: 400px; margin-top: 20px; }
</style>

<!-- Your form is already here -->

<!-- Add the map after the form fields -->
<div id="map"></div>


<script>
    // Initialize map (centered in Manila as default)
    var map = L.map('map').setView([14.4655992, 121.1946487], 13);

    // Add OSM tiles
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '© OpenStreetMap contributors'
    }).addTo(map);

    var marker;

    // On map click, set marker and update inputs
    map.on('click', function(e) {
        if (marker) {
            map.removeLayer(marker);
        }
        marker = L.marker(e.latlng).addTo(map);

        document.getElementById('latitude').value = e.latlng.lat.toFixed(7);
        document.getElementById('longitude').value = e.latlng.lng.toFixed(7);
    });
</script>

</x-userLayout>
