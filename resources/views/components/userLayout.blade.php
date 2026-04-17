<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TalipaApp</title>
    @php
        $manifest = json_decode(file_get_contents(public_path('build/manifest.json')), true);
    @endphp

    <link rel="stylesheet" href="{{ secure_asset('leaflet/leaflet.css') }}" />
    <script src="{{ secure_asset('leaflet/leaflet.js') }}"></script>

    <link rel="stylesheet" href="{{ secure_asset('build/' . $manifest['resources/css/app.css']['file']) }}">
    <script type="module" src="{{ secure_asset('build/' . $manifest['resources/js/app.js']['file']) }}"></script>

    <script src="//unpkg.com/alpinejs" defer></script>

    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        
        .leaflet-container {
    z-index: 0 !important;
}

header {
    position: sticky;
    z-index: 10000;
}
    </style>
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate" />
<meta http-equiv="Pragma" content="no-cache" />
<meta http-equiv="Expires" content="0" />


</head>
<body class="bg-gray-50 min-h-screen">
<div id="pb-bg"></div>
{{-- ===================== NAVBAR ===================== --}}
<header class="w-full bg-green-600 border-b border-green-700 shadow-md sticky top-0 z-[10000]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-[80px] flex items-center justify-between gap-6">


        {{-- Logo --}}
        <a href="https://talipaapp.shop" class="flex items-center gap-2.5 group flex-shrink-0">
            <div class="w-9 h-9 rounded-xl  flex items-center justify-center  group-hover:bg-green-700 transition-colors duration-200">
                <img src="{{ asset('images/logo.png') }}" class="w-6 h-6 object-contain brightness-0 invert" alt="TalipaApp Logo">
            </div>
            <span class="font-extrabold text-xl tracking-tight text-gray-900 group-hover:text-green-700 transition-colors duration-200">
                Talipa<span class="text-green-600">App</span>
            </span>
        </a>

        {{-- Center Nav (Desktop) --}}
        @auth
        <nav class="hidden sm:flex items-center gap-1">

            {{-- Home --}}
            <a href="{{ route('show.menu') }}"
               class="group flex items-center gap-2 px-3.5 py-2 rounded-xl text-sm font-medium text-gray-600 hover:text-green-700 hover:bg-green-50 transition-all duration-200">
                <span class="w-8 h-8 flex items-center justify-center rounded-lg group-hover:bg-green-600 transition-colors duration-200">
    <svg class="w-5 h-5 text-gray-700 group-hover:text-white transition-colors duration-200" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M3 9.75L12 3l9 6.75V20a1 1 0 01-1 1H5a1 1 0 01-1-1V9.75z"/>
        <path stroke-linecap="round" stroke-linejoin="round" d="M9 21V12h6v9"/>
    </svg>
</span>
                <span class="hidden lg:inline">Home</span>
            </a>

            {{-- Fast Search --}}
            <a href="{{ route('user.fastSearch') }}"
               class="group flex items-center gap-2 px-3.5 py-2 rounded-xl text-sm font-medium text-gray-600 hover:text-green-700 hover:bg-green-50 transition-all duration-200">
                <span class="w-8 h-8 flex items-center justify-center rounded-lg group-hover:bg-green-600 transition-colors duration-200">
    <svg class="w-5 h-5 text-gray-700 group-hover:text-white transition-colors duration-200" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="7"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 16.5l4 4"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 11h6M11 8v6"/>
                    </svg>
                </span>
                <span class="hidden lg:inline">Fast Search</span>
            </a>

            {{-- Fast Search Group --}}
            <a href="{{ route('user.fastSearchGroup') }}"
               class="group flex items-center gap-2 px-3.5 py-2 rounded-xl text-sm font-medium text-gray-600 hover:text-green-700 hover:bg-green-50 transition-all duration-200">
               <span class="w-8 h-8 flex items-center justify-center rounded-lg group-hover:bg-green-600 transition-colors duration-200">
    <svg class="w-5 h-5 text-gray-700 group-hover:text-white transition-colors duration-200" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/>
                        <rect x="9" y="3" width="6" height="4" rx="1" ry="1"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6M9 16h4"/>
                    </svg>
                </span>
                <span class="hidden lg:inline">Group Search</span>
            </a>

            {{-- Cart --}}
            <a href="{{ route('cart.userCart') }}"
               class="group flex items-center gap-2 px-3.5 py-2 rounded-xl text-sm font-medium text-gray-600 hover:text-green-700 hover:bg-green-50 transition-all duration-200">
              <span class="w-8 h-8 flex items-center justify-center rounded-lg group-hover:bg-green-600 transition-colors duration-200">
    <svg class="w-5 h-5 text-gray-700 group-hover:text-white transition-colors duration-200" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/>
                        <line x1="3" y1="6" x2="21" y2="6"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 10a4 4 0 01-8 0"/>
                    </svg>
                </span>
                <span class="hidden lg:inline">Cart</span>
            </a>

            {{-- Sell --}}
            <a href="{{ route('user.sellView') }}"
               class="group flex items-center gap-2 px-3.5 py-2 rounded-xl text-sm font-medium text-gray-600 hover:text-green-700 hover:bg-green-50 transition-all duration-200">
               <span class="w-8 h-8 flex items-center justify-center rounded-lg group-hover:bg-green-600 transition-colors duration-200">
    <svg class="w-5 h-5 text-gray-700 group-hover:text-white transition-colors duration-200" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="9"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v8M8 12h8"/>
                    </svg>
                </span>
                <span class="hidden lg:inline">Sell</span>
            </a>

        </nav>
        @endauth

        @guest
        <nav class="hidden sm:flex items-center gap-1">
            <a href="{{ route('show.menu') }}"
               class="group flex items-center gap-2 px-3.5 py-2 rounded-xl text-sm font-medium text-gray-600 hover:text-green-700 hover:bg-green-50 transition-all duration-200">
              <span class="w-8 h-8 flex items-center justify-center rounded-lg group-hover:bg-green-600 transition-colors duration-200">
    <svg class="w-5 h-5 text-gray-700 group-hover:text-white transition-colors duration-200" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 9.75L12 3l9 6.75V20a1 1 0 01-1 1H5a1 1 0 01-1-1V9.75z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 21V12h6v9"/>
                    </svg>
                </span>
                <span class="hidden lg:inline">Home</span>
            </a>
        </nav>
        @endguest

        {{-- Right Side: Mobile Hamburger + Account Dropdown --}}
        <div class="flex items-center gap-2">

            {{-- Mobile Hamburger (auth only) --}}
            @auth
            <div class="sm:hidden relative" x-data="{ open: false }">
                <button @click="open = !open"
                        class="w-9 h-9 flex items-center justify-center rounded-xl bg-green-600 hover:bg-green-700 text-white transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>

                <div x-show="open"
                     x-transition:enter="transition ease-out duration-150"
                     x-transition:enter-start="opacity-0 -translate-y-1 scale-95"
                     x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                     x-transition:leave="transition ease-in duration-100"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0 scale-95"
                     @click.away="open = false"
                     class="absolute right-0 mt-2 w-52 bg-white border border-gray-100 rounded-2xl shadow-xl flex flex-col p-2 z-[11000]">

                    <a href="{{ route('show.menu') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-gray-700 hover:bg-green-50 hover:text-green-700 transition-colors">
                        <span class="w-7 h-7 flex items-center justify-center rounded-lg bg-green-100">
                            <svg class="w-3.5 h-3.5 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 9.75L12 3l9 6.75V20a1 1 0 01-1 1H5a1 1 0 01-1-1V9.75z"/><path stroke-linecap="round" stroke-linejoin="round" d="M9 21V12h6v9"/></svg>
                        </span>
                        Home
                    </a>
                    <a href="{{ route('user.fastSearch') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-gray-700 hover:bg-green-50 hover:text-green-700 transition-colors">
                        <span class="w-7 h-7 flex items-center justify-center rounded-lg bg-green-100">
                            <svg class="w-3.5 h-3.5 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 16.5l4 4"/><path stroke-linecap="round" stroke-linejoin="round" d="M8 11h6M11 8v6"/></svg>
                        </span>
                        Fast Search
                    </a>
                    <a href="{{ route('user.fastSearchGroup') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-gray-700 hover:bg-green-50 hover:text-green-700 transition-colors">
                        <span class="w-7 h-7 flex items-center justify-center rounded-lg bg-green-100">
                            <svg class="w-3.5 h-3.5 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6M9 16h4"/></svg>
                        </span>
                        Group Search
                    </a>
                    <a href="{{ route('cart.userCart') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-gray-700 hover:bg-green-50 hover:text-green-700 transition-colors">
                        <span class="w-7 h-7 flex items-center justify-center rounded-lg bg-green-100">
                            <svg class="w-3.5 h-3.5 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path stroke-linecap="round" stroke-linejoin="round" d="M16 10a4 4 0 01-8 0"/></svg>
                        </span>
                        Cart
                    </a>
                    <a href="{{ route('user.sellView') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-gray-700 hover:bg-green-50 hover:text-green-700 transition-colors">
                        <span class="w-7 h-7 flex items-center justify-center rounded-lg bg-green-100">
                            <svg class="w-3.5 h-3.5 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v8M8 12h8"/></svg>
                        </span>
                        Sell
                    </a>

                </div>
            </div>
            @endauth

            {{-- Account Dropdown --}}
            @php
                $isGuest = auth()->guest();
                $isAuth  = auth()->check();
            @endphp

            <div class="relative" x-data="{ open: false }">
                <button @click="open = !open"
                        class="flex items-center gap-2 px-3.5 py-2 rounded-xl border border-gray-200 hover:border-green-400 hover:bg-green-50 text-sm font-semibold text-gray-700 hover:text-green-700 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-1">
                    <span class="w-6 h-6 rounded-full bg-green-600 flex items-center justify-center flex-shrink-0">
                        <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/>
                            <circle cx="12" cy="7" r="4"/>
                        </svg>
                    </span>
                    <span class="max-w-[100px] truncate">
                        @if ($isGuest) Account @else {{ Auth::user()->username }} @endif
                    </span>
                    <svg class="w-3 h-3 text-gray-400 flex-shrink-0 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 10 6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m1 1 4 4 4-4"/>
                    </svg>
                </button>

                @guest
                <div x-show="open"
                     x-transition:enter="transition ease-out duration-150"
                     x-transition:enter-start="opacity-0 -translate-y-1 scale-95"
                     x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                     x-transition:leave="transition ease-in duration-100"
                     x-transition:leave-end="opacity-0 scale-95"
                     @click.away="open = false"
                     class="absolute right-0 mt-2 w-48 bg-white border border-gray-100 rounded-2xl shadow-xl p-2 z-[11000]">
                    <a href="{{ route('show.login') }}"
   class="w-full flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-medium text-gray-700 hover:bg-green-50 hover:text-green-700 transition-colors">
    <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4M10 17l5-5-5-5M15 12H3"/>
    </svg>
    Log in / Register
</a>

                </div>
                @endguest

                @auth
                <div x-show="open"
                     x-transition:enter="transition ease-out duration-150"
                     x-transition:enter-start="opacity-0 -translate-y-1 scale-95"
                     x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                     x-transition:leave="transition ease-in duration-100"
                     x-transition:leave-end="opacity-0 scale-95"
                     @click.away="open = false"
                     class="absolute right-0 mt-2 w-52 bg-white border border-gray-100 rounded-2xl shadow-xl overflow-hidden z-[11000]">

                    {{-- User Info Header --}}
                    <a href="{{ route('user.info') }}"
                       class="flex items-center gap-3 px-4 py-3.5 bg-gradient-to-br from-green-50 to-emerald-50 hover:from-green-100 hover:to-emerald-100 border-b border-green-100 transition-colors">
                        <div class="w-9 h-9 rounded-full bg-green-600 flex items-center justify-center flex-shrink-0 shadow-sm">
                            <span class="text-white text-xs font-bold uppercase">{{ substr(Auth::user()->username, 0, 2) }}</span>
                        </div>
                        <div class="overflow-hidden">
                            <div class="text-sm font-semibold text-gray-900 truncate">{{ Auth::user()->username }}</div>
                            <div class="text-xs text-gray-500 truncate">{{ Auth::user()->email }}</div>
                        </div>
                    </a>
                    
                    
                     <a href="{{ route('recipes.index') }}" 
                       class="flex items-center gap-3 px-4 py-3.5 bg-gradient-to-br from-green-50 to-emerald-50 hover:from-green-100 hover:to-emerald-100 border-b border-green-100 transition-colors">
                        <h1>Recipes</h1>
                    </a>

   

                    {{-- Sign Out --}}
                    <div class="px-2 pb-2">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit"
                                    class="w-full flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm font-medium text-red-600 hover:bg-red-50 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                </svg>
                                Sign out
                            </button>
                        </form>
                    </div>

                </div>
                @endauth
            </div>
            {{-- End Account Dropdown --}}

        </div>
        {{-- End Right Side --}}

    </div>
</header>
{{-- ===================== END NAVBAR ===================== --}}

<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 pt-[80px]">
    <div class="green-glass">
        {{ $slot }}
    </div>
</main>
<script>
const bg = document.getElementById('pb-bg');

document.addEventListener('mousemove', (e) => {
    const x = (e.clientX / window.innerWidth - 0.5) * 20; // adjust 20 for more/less movement
    const y = (e.clientY / window.innerHeight - 0.5) * 20;
    bg.style.transform = `translate(${x}px, ${y}px) scale(1.1)`;
});
</script>

</body>
</html>



<style>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

body { 
    font-family: 'Plus Jakarta Sans', sans-serif;
    position: relative;
    min-height: 100vh;
    background: transparent;
}

/* Blurry Background */
#pb-bg {
    position: fixed;
    top: 0;
    left: 0;
    width: 110%; /* slightly larger to allow movement */
    height: 110%;
    background-image: url('{{ asset("images/pm_bg.jpg") }}');
    background-size: cover;
    background-position: center;
    filter: blur(10px);
    transform: translate(0, 0) scale(1.1);
    z-index: -2; /* behind everything */
    transition: transform 0.1s ease-out; /* smooth movement */
}


/* Optional overlay (makes UI easier to read) */
body::after {
    content: "";
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(255,255,255,0.6);
    z-index: -1;
}

.leaflet-container {
    z-index: 0 !important;
}

header {
    position: sticky;
    z-index: 10000;
}
/* Green transparent middle container */
.green-glass {
    background: rgba(16, 185, 129, 0.35);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    border: 1px solid rgba(16, 185, 129, 0.25);
    border-radius: 20px;
    padding: 24px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);

    max-width: 1600px;   /* decrease width here */
    margin: 0 auto;     /* center horizontally */
}


</style>
