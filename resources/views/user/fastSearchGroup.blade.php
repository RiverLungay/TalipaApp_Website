  <x-userLayout>
<p id="loading" style="display:none; text-align:center; margin-top:10px; color:black;">
    Loading...
</p>


@if(session('success'))
<div class="bg-green-100">
    {{ session('success') }}
</div>
@endif

@if(session('error'))
<div class="bg-red-100">
    {{ session('error') }}
</div>
@endif


<div class="flex flex-col lg:flex-row gap-6 mx-4" style="height: calc(100vh - 68px);">

  <!-- Left Column: Search + Buttons + Table -->
  <div class="flex-1 flex flex-col overflow-y-auto p-4 gap-4">
    
    <!-- Top Controls -->
    <div class="flex flex-col sm:flex-row sm:items-center gap-3">
      <!-- Search Form -->
      <form action="/api/describe-dish" method="POST" class="flex-1 w-full relative flex items-center gap-2">
        @csrf
        <label for="search1" class="sr-only">Search</label>
        <div class="relative flex-1">
          <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
            <svg class="w-5 h-5 text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
              <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                    d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
            </svg>
          </div>
          <input type="text" id="search1" name="search1" 
                 class="block w-full p-4 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 
                        focus:ring-blue-500 focus:border-blue-500" 
                 placeholder="Search Product Location" />
        </div>

        <!-- Buttons next to input -->
        <div class="flex flex-wrap gap-2">
          <select id="languageSelect"
                  class="text-sm border border-gray-300 rounded-lg px-3 py-2 bg-gray-50 focus:ring-blue-500 focus:border-blue-500">
            <option value="english">English</option>
            <option value="filipino">Filipino</option>
          </select>

          <button type="button" id="btn_add"
                  class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none
                         focus:ring-blue-300 font-medium rounded-lg text-sm px-4 py-2 transition">
            Add
          </button>

          <button type="button" id="btn_ingre"
                  class="text-white bg-red-600 hover:bg-red-700 focus:ring-4 focus:outline-none
                         focus:ring-red-300 font-medium rounded-lg text-sm px-4 py-2 transition">
            Ingredients
          </button>

          <!-- Image Upload -->
          <label for="imageInput" 
                 class="cursor-pointer flex items-center justify-center gap-2 bg-green-600 hover:bg-green-700 text-white px-4 py-3 rounded-lg font-medium shadow-md transition">
            <svg class="w-5 h-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Image
          </label>
          <input type="file" id="imageInput" name="image" class="hidden" required>

          <!-- Audio Upload -->
          <label for="audioInput" 
                 class="cursor-pointer flex items-center justify-center gap-2 bg-purple-500 hover:bg-purple-600 text-white px-4 py-3 rounded-lg font-medium shadow-md transition">
            <svg class="w-5 h-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Voice
          </label>
          <input type="file" name="audio" id="audioInput" accept="audio/*" class="hidden" required>
        </div>
      </form>
    </div>
<!-- Number of People -->
<input type="number" id="numPeople" name="numPeople" min="1" value="1"
       class="w-24 p-2 border border-gray-300 rounded text-sm" placeholder="People">

    <!-- Tags -->
    <div id="tags_container" class="mt-3"></div>
    <div id="clearTagsContainer" class="my-2" style="display: none;">
      <button id="btn_clearTags" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">
        Clear All Tags
      </button>
    </div>

    <!-- Table -->
    <div class="overflow-x-auto">
      <table class="w-full text-lg text-left text-gray-600 border-collapse">
        <thead class="bg-gray-100 text-gray-800 text-sm uppercase tracking-wide">
          <tr>
            <th scope="col" class="px-6 py-3">Store Name</th>
            <th scope="col" class="px-6 py-3">Address</th>
            <th scope="col" class="px-6 py-3">Price</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
          @foreach ($stores as $store)
            @foreach ($store->matched_products as $item)
              <tr class="hover:bg-gray-50 transition cursor-pointer"  
                  data-lat="{{ $store->latitude }}"  
                  data-lng="{{ $store->longitude }}">
                <td class="px-6 py-4 font-medium text-gray-900">{{ $store->store_name }}</td>
                <td class="px-6 py-4">{{ $store->store_address }}</td>
                <td class="px-6 py-4">₱{{ $item->product_price }}</td>
              </tr>
            @endforeach
          @endforeach
        </tbody>
      </table>
    </div>
  </div>

<!-- Right Column: Map -->
  <div class="flex-1 flex flex-col">
    <!-- Map fills all available height -->
    <div id="map" class="flex-1 w-full rounded-lg shadow-md min-h-full"></div>

    <!-- Button stays below map -->
   
    <div class="flex justify-center mt-4">
        <button id="btn-set-location" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Set My Location
        </button>
    </div>
</div>



{{-- Modal --}}
<body>

  <div id="map"></div>

  <!-- your modal should be here, not inside map -->
  <div id="storeModal" class=" hidden fixed inset-0  bg-opacity-50 flex justify-center items-center z-1000">
      <div class="w-[600px] bg-white p-6 rounded-lg w-96">
          <h2 id="modalStoreName" class="text-xl font-bold mb-4"></h2>
          <div id="modalMessage" class="mb-3"></div>
           <ul id="modalProductList" class="space-y-4 max-h-80 overflow-y-auto pr-2"></ul>
          <button onclick="document.getElementById('storeModal').classList.add('hidden')" 
                  class="mt-4 bg-red-500 text-white px-4 py-2 rounded">
              Close
          </button>
      </div>
  </div>







    <script>
     var map = L.map('map').setView([12.8797, 121.7740], 6); // Default PH view
     const latInput = document.getElementById('latitude');
    const lngInput = document.getElementById('longitude');

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '© OpenStreetMap'
    }).addTo(map);

    // ✅ Add green marker for user location
    var userMarker = null;
    var userLat = sessionStorage.getItem('userLat') ? parseFloat(sessionStorage.getItem('userLat')) : null;
    var userLng = sessionStorage.getItem('userLng') ? parseFloat(sessionStorage.getItem('userLng')) : null;

 function requestUserLocation() {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(function(position) {
            userLat = position.coords.latitude;
            userLng = position.coords.longitude;

            // Save in sessionStorage
            sessionStorage.setItem('userLat', userLat);
            sessionStorage.setItem('userLng', userLng);

            // ✅ Update or add user marker on the map
            if (!userMarker) {
                userMarker = L.marker([userLat, userLng], {
                    icon: L.icon({
                        iconUrl: "https://maps.google.com/mapfiles/ms/icons/green-dot.png",
                        iconSize: [32, 32]
                    })
                }).addTo(map).bindPopup("📍 You are here");
            } else {
                userMarker.setLatLng([userLat, userLng]);
            }

            userMarker.openPopup();
            map.setView([userLat, userLng], 13);

            // ✅ Fill hidden inputs in search form (for controller)
            const latInput = document.getElementById('latitude');
            const lngInput = document.getElementById('longitude');
            if (latInput && lngInput) {
                latInput.value = userLat;
                lngInput.value = userLng;
            }

        }, function() {
            console.warn("Geolocation blocked or unavailable.");
        });
    } else {
        console.warn("Geolocation not supported by browser.");
    }
}

    // ✅ Use stored session location if available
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

    // ✅ Add store markers from backend
    var stores = @json($stores);
    if (stores.length > 0) {
        stores.forEach(function(store) {
            if (store.latitude && store.longitude) {
                var marker = L.marker([store.latitude, store.longitude]).addTo(map);
                marker.bindPopup("<b>" + store.store_name + "</b><br>" + (store.store_address ?? ""));
            }
        });
    }

    // ✅ Add "Locate Me" button
     var locateControl = L.control({position: 'topleft'});
    locateControl.onAdd = function(map) {
        var div = L.DomUtil.create('div', 'leaflet-bar leaflet-control leaflet-control-custom');
        div.innerHTML = '<img src="https://maps.google.com/mapfiles/ms/icons/green-dot.png" style="width:24px;height:24px;cursor:pointer;" title="Go to my location">';
        div.onclick = function() {
            if (userLat && userLng) {
                map.setView([userLat, userLng], 13);
                if (userMarker) userMarker.openPopup();
            } else {
                requestUserLocation();
            }
        };
        return div;
    };
    locateControl.addTo(map);

// Flag to enable "pick location mode"
var pickingLocation = false;

// Button to start picking
document.getElementById('btn-set-location').addEventListener('click', function() {
    pickingLocation = true;
    alert("Click anywhere on the map to set your location.");

    // Turn marker yellow immediately
    if (!userMarker) {
        userMarker = L.marker([userLat || 12.8797, userLng || 121.7740], {
            icon: L.icon({
                iconUrl: "https://maps.google.com/mapfiles/ms/icons/red-dot.png",
                iconSize: [32, 32]
            })
        }).addTo(map).bindPopup("📍 You are here");
    } else {
        userMarker.setIcon(L.icon({
            iconUrl: "https://maps.google.com/mapfiles/ms/icons/red-dot.png",
            iconSize: [32, 32]
        }));
    }
});

// Map click to set location
map.on('click', function(e) {
    if (!pickingLocation) return;

    // Update coordinates
    userLat = e.latlng.lat;
    userLng = e.latlng.lng;

    // Save to sessionStorage
    sessionStorage.setItem('userLat', userLat);
    sessionStorage.setItem('userLng', userLng);

    // Update marker position
    if (!userMarker) {
        userMarker = L.marker([userLat, userLng], {
            icon: L.icon({
                iconUrl: "https://maps.google.com/mapfiles/ms/icons/green-dot.png",
                iconSize: [32, 32]
            })
        }).addTo(map).bindPopup("📍 You are here");
    } else {
        userMarker.setLatLng([userLat, userLng]);

        // Turn back to green
        userMarker.setIcon(L.icon({
            iconUrl: "https://maps.google.com/mapfiles/ms/icons/green-dot.png",
            iconSize: [32, 32]
        }));
    }

    userMarker.openPopup();
    map.setView([userLat, userLng], 13);
        latInput.value = userLat;
     lngInput.value = userLng;
    

    pickingLocation = false; // Exit pick mode
    alert("Location updated!");
});



if (stores.length > 0) {
    var bounds = [];
    stores.forEach(function(store) {
        if (store.latitude && store.longitude) {
            var marker = L.marker([store.latitude, store.longitude]).addTo(map);

            // Bind popup (optional)
            marker.bindPopup("<b>" + store.store_name + "</b><br>" + (store.address ?? ''));

            // ✅ Click event for this marker
            marker.on("click", function() {
                document.getElementById("modalStoreName").innerText = store.store_name;

                var productList = document.getElementById("modalProductList");
                productList.innerHTML = "";
if (store.matched_products && store.matched_products.length > 0) {
    store.matched_products.forEach(function(product) {
        // Create container
        var li = document.createElement("li");
        li.classList.add("mb-4", "p-3", "border", "rounded", "bg-gray-50");

        // Product name
        var name = document.createElement("h3");
        name.textContent = product.product_name;
        name.classList.add("font-bold", "text-gray-800", "text-2xl" );

        // Product image
        if (product.product_image) {
            var img = document.createElement("img");
            img.src = "/uploads/" + product.product_image;

            img.alt = product.product_name;
            img.classList.add("w-[80%]", "h-60", "object-cover", "rounded", "my-2");
            li.appendChild(img);
        }

       var price = document.createElement("p");
            price.textContent = "₱" + product.product_price+ " per "+product.product_unit;
            price.classList.add("text-xl", "text-gray-600");
            li.appendChild(price);
            
            var qty = document.createElement("p");
            qty.textContent = "Quantity Left:" + product.product_qty
            qty.classList.add("text-xl", "text-gray-600");
            li.appendChild(qty);
            
            var qtyInput = document.createElement("input");
            qtyInput.type = "number";
            qtyInput.min = 1;
            qtyInput.max = product.product_qty;
            qtyInput.value = 1;
            qtyInput.classList.add("w-16", "border", "rounded", "px-2", "py-1", "ml-2");
            li.appendChild(qtyInput);

            

   
        // Product description
        if (product.product_description) {
            var desc = document.createElement("p");
            desc.textContent = product.product_description ?? "No description available";
            desc.classList.add("text-sm", "text-gray-600", "p-2", "border", "rounded", "max-h-30", "overflow-y-auto");

            li.appendChild(desc);
        }

         


        // Append name last so it's always shown on top
        li.insertBefore(name, li.firstChild);

        // Add this product card to list
        productList.appendChild(li);




var addBtn = document.createElement("button");
addBtn.textContent = "Add to Cart";
addBtn.classList.add("bg-blue-600", "text-white", "px-4", "py-2", "rounded", "mt-2");

addBtn.onclick = function () {
    addBtn.disabled = true;

    let formData = new FormData();
    formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
    formData.append('product_id', product.id);
    formData.append('quantity', qtyInput.value);

    fetch("/cart/add", {
        method: "POST",
        body: formData
    })
    .then(async response => {
        if (response.ok) {
            // ✅ Show success message instead of redirect
            showCartMessage("✅ Product successfully added to cart!");
            return;
        }

        // ❌ If backend returned error
        let data = {};
        try { data = await response.json(); } catch {}

        alert(data.error || "⚠️ Failed to add to cart");
    })
    .catch(err => {
        console.error(err);
        alert("⚠️ Failed to add to cart");
    })
    .finally(() => {
        addBtn.disabled = false;
    });
};



li.appendChild(addBtn);


    });
                } else {
                    productList.innerHTML = "<li>No matching product found</li>";
                }

                document.getElementById("storeModal").classList.remove("hidden");
            });

            bounds.push([store.latitude, store.longitude]);
        }
    });
    if (bounds.length > 0) map.fitBounds(bounds);
}







//ZOOM LOcation on table
document.querySelectorAll("tbody tr").forEach(function(row) {
    row.addEventListener("click", function() {
        // remove highlight from others
        document.querySelectorAll("tbody tr").forEach(r => r.classList.remove("bg-blue-100"));

        // highlight clicked
        this.classList.add("bg-blue-100");

        var lat = this.getAttribute("data-lat");
        var lng = this.getAttribute("data-lng");

        if (lat && lng) {
            map.setView([lat, lng], 15);
        }
    });
});


        const input = document.getElementById("search1");
        const btnAdd = document.getElementById("btn_add");
        const tagsContainer = document.getElementById("tags_container");
        const clearTagsContainer = document.getElementById("clearTagsContainer");
        const btnClearTags = document.getElementById("btn_clearTags");
        const userId = '{{ auth()->id() ?? "guest" }}';
        let currentRow = null;
        let tagCount = 0;
        let tags = [];

        // Load saved tags when page loads
        window.addEventListener('load', function() {
    loadTagsFromStorage();
    toggleClearButton();

    // Load recipe if it exists
    const savedRecipe = sessionStorage.getItem(`savedRecipe_${userId}`);
    if (savedRecipe) {
        displayRecipe(savedRecipe);
    }
});


        // Allow adding tags with Enter key
        input.addEventListener("keypress", (e) => {
            if (e.key === "Enter") {
                addTag();
            }
        });

        btnAdd.addEventListener("click", () => addTag(input.value.trim()));


        function toggleClearButton() {
            console.log(tags.length)
    if (tags.length > 0) {
        clearTagsContainer.style.display = "block";
    } else {
        clearTagsContainer.style.display = "none";
    }
}



    function addTag($itemz) {
    const value = $itemz;

    // Update Clear button visibility immediately


    if (value === "" || tags.includes(value)) return; // Prevent duplicates / empty

    tags.push(value);
    createTagElement(value);
    saveTagsToStorage();
    input.value = ""; // clear input
    console.log(tags.length)
    toggleClearButton(); // Update after adding
}

        function createTagElement(value) {
            // Create new row if needed
            
            if (tagCount % 5 === 0 || !currentRow) {
    currentRow = document.createElement("div");
    currentRow.className = "flex flex-wrap gap-2 mb-2";
    tagsContainer.appendChild(currentRow);
    
   
}


             const tag = document.createElement("div");
    tag.className = "flex items-center bg-blue-100 text-blue-800 text-sm font-medium px-3 py-1 rounded-full";

   tag.innerHTML = `
    <form action="{{ route('user.fastSearchGroup') }}" method="GET" class="flex items-center">
        <input type="hidden" name="search" value="${value}">
        <input type="hidden" name="latitude" id="group-lat" value="${sessionStorage.getItem('userLat') || ''}">
        <input type="hidden" name="longitude" id="group-lng" value="${sessionStorage.getItem('userLng') || ''}">
        <button type="submit" class="flex items-center">
            <span>${value}</span>
        </button>
    </form>
    <button type="button" class="ml-2 text-blue-500 hover:text-blue-700 font-bold">×</button>
`;

            // Remove tag when x is clicked
            tag.querySelector("button[type='button']").addEventListener("click", () => {
                // Remove from tags array
                const index = tags.indexOf(value);
                if (index > -1) {
                    tags.splice(index, 1);
                }

                tag.remove();
                tagCount--;
                toggleClearButton()

                // Remove empty rows
                if (currentRow && currentRow.children.length === 0) {
                    currentRow.remove();
                    const rows = tagsContainer.children;
                    currentRow = rows.length > 0 ? rows[rows.length - 1] : null;
                }

                saveTagsToStorage();
              
            });

            currentRow.appendChild(tag);
tagCount++;


            
        }

        function saveTagsToStorage() {
            // Save tags to sessionStorage (persists across pages in same tab)
            try {
                sessionStorage.setItem(`searchTags_${userId}`, JSON.stringify(tags));
            } catch (e) {
                console.log('Could not save tags');
            }
        }

        function loadTagsFromStorage() {
            try {
                  const savedTags = sessionStorage.getItem(`searchTags_${userId}`);
                if (savedTags) {
                    const parsedTags = JSON.parse(savedTags);
                    
                    // Restore each tag
                    parsedTags.forEach(tagValue => {
                        if (tagValue && tagValue.trim() && !tags.includes(tagValue)) {
                            tags.push(tagValue);
                            createTagElement(tagValue);
                        }
                    });
                }
                  
            } catch (e) {
                console.log('Could not load saved tags');
            }
        }

btnClearTags.addEventListener("click", () => {
    tags = [];
    tagCount = 0;
    currentRow = null;
    tagsContainer.innerHTML = "";
    saveTagsToStorage();
    toggleClearButton();

    // Clear saved recipe
    sessionStorage.removeItem(`savedRecipe_${userId}`);
    const recipeContainer = document.getElementById("recipeContainer");
    if (recipeContainer) recipeContainer.remove();
});








 const btnIngre = document.getElementById("btn_ingre");
const dishInput = document.getElementById("search1");
const languageSelect = document.getElementById("languageSelect");
const numPeopleInput = document.getElementById("numPeople");

btnIngre.addEventListener("click", function() {
    const dishName = dishInput.value.trim();
    const language = languageSelect.value;
    const numPeople = parseInt(numPeopleInput.value) || 1;

    if (!dishName) return alert("Please enter a dish name.");
    if (numPeople < 1) return alert("Number of people must be at least 1.");

    showLoading();

    fetch("/api/describe-dish", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ dish: dishName, language: language, numPeople: numPeople })
    })
    .then(response => response.json())
    .then(data => {
        hideLoading();

        // Add only ingredient names to tags (no quantities)
        if (data.ingredients) {
            data.ingredients.forEach(item => addTag(item));
        }

        // Display full recipe with quantities and instructions
        if (data.recipe) {
            displayRecipe(data.recipe);
        }
    })
    .catch(err => {
        hideLoading();
        console.error("Error loading ingredients:", err);
    });
});

function displayRecipe(recipeText) {
    if (typeof recipeText !== 'string') {
        recipeText = JSON.stringify(recipeText, null, 2);
    }

    // Save recipe to sessionStorage
    sessionStorage.setItem(`savedRecipe_${userId}`, recipeText);

    let steps = recipeText.split(/\n|(?=\d+\.)/);
    let html = `
        <div class="flex justify-between items-center mb-2">
            <h3 class="font-bold">Generated Recipe:</h3>
            <button id="saveRecipeBtn"
                class="bg-green-600 text-white px-3 py-1 rounded hover:bg-green-700">
                Save Recipe
            </button>
        </div>
        <ol class="list-decimal list-inside">
    `;

    steps.forEach(step => {
        if (step.trim()) html += `<li>${step.trim()}</li>`;
    });

    html += '</ol>';

    let recipeContainer = document.getElementById("recipeContainer");
    if (!recipeContainer) {
        recipeContainer = document.createElement("div");
        recipeContainer.id = "recipeContainer";
        recipeContainer.className = "mt-4 p-4 border border-gray-300 rounded bg-gray-50";
        document.getElementById("tags_container").after(recipeContainer);
    }

    recipeContainer.innerHTML = html;

    // Save button click
    document.getElementById("saveRecipeBtn").addEventListener("click", function() {
        saveRecipe(recipeText);
    });
}



function saveRecipe(recipeText) {
    let title = prompt("Enter Recipe Name:");

    if (!title) return;

    fetch("/save-recipe", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            title: title,
            recipe: recipeText
        })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            alert("✅ Recipe saved successfully!");
        } else {
            alert("⚠️ Failed to save recipe");
        }
    })
    .catch(err => {
        console.error(err);
        alert("⚠️ Error saving recipe");
    });
}

document.addEventListener('DOMContentLoaded', function() {
    const imageInput = document.getElementById('imageInput');
    const form = document.getElementById('uploadForm');

    imageInput.addEventListener('change', function() {

    showLoading();

    const formData = new FormData(form);
    formData.append('language', languageSelect.value);
    
    fetch('/api/describe-dishImage', { 
        method: 'POST', 
        body: formData 
    })
    .then(response => response.json())
    .then(data => {
        hideLoading();

        console.log("Image response:", data);

        let dishName = data.dish || data.dish_name || data.object;

        if (dishName) {
            dishInput.value = dishName;
            btnIngre.click();
        }
    })
    .catch(err => {
        hideLoading();
        console.error("Fetch error:", err);
    });
});
});






document.getElementById('audioInput').addEventListener('change', async function () {

    showLoading();

    const file = this.files[0];
    if (!file) return;

    const formData = new FormData();
    formData.append('audio', file);
    formData.append('language', languageSelect.value);
   
    formData.append('_token', document.querySelector('input[name="_token"]').value);
 

    try {
        const response = await fetch('/api/describe-audioIngredients', {
    method: 'POST',
    body: formData
});

const data = await response.json();

hideLoading();

let ingredients = data.ingredients || [];

ingredients.forEach(ing => addTag(ing));

    } catch (error) {
        hideLoading();
        console.error("Upload failed:", error);
    }
});


function showLoading() {
    document.getElementById('loading').style.display = 'block';
}

function hideLoading() {
    document.getElementById('loading').style.display = 'none';
}

function showCartMessage(message) {
    const container = document.getElementById("modalMessage");

    if (!container) {
        console.error("modalMessage not found");
        return;
    }

    // Create message element
    const msg = document.createElement("div");
    msg.className = "bg-green-200 text-black px-3 py-2 rounded shadow";
    msg.textContent = message;

    // Clear previous messages (optional)
    container.innerHTML = "";
    container.appendChild(msg);

    // Auto remove after 2 seconds
    setTimeout(() => {
        msg.remove();
    }, 2000);
}
    </script>
</x-userLayout>

