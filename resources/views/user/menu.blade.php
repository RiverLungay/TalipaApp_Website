<x-userLayout>
<!-- search -->
    <form action="{{ route('show.menu') }}" method="GET" class="max-w-md mx-auto my-4">
        <label for="search" class="sr-only">Search</label>
        <div class="relative">
            <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                <svg class="w-5 h-5 text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
                </svg>
            </div>
            <input type="text" name="search" id="search" value="{{ request('search') }}"
                   class="block w-full p-3 ps-10 text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-green-500 focus:border-green-500"
                   placeholder="Search products..." />
            <button type="submit"
                    class="absolute end-2.5 bottom-2.5 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-lg text-sm px-4 py-2 transition duration-300">
                Search
            </button>
        </div>
    </form>


<!-- Categories -->


<div class="w-full  flex justify-center items-center sm:m-a  mb-5 mt-5 "> 

<div class="w-[90%] grid  gap-0 grid-cols-3 sm:w-[70%]  sm:gap-10 sm:grid-cols-9 flex items-center sm:m-a   sm:pl-12 "> 
        <form action="{{route('show.menu')}}" method="GET">
        @csrf
<button type="submit" class=" w-[100px] text-white bg-green-600 hover:bg-green-700 focus:ring-4 focus:outline-none focus:ring-purple-300 dark:focus:ring-purple-800 font-semibold rounded-lg text-sm px-5 py-2.5 text-center me-2 mb-2 cursor-pointer">All</button>


<input type="hidden" name="all" value="all">

</form>

    @foreach ($categories as $category )

    <form action="{{route('show.menu')}}" method="GET">
        @csrf
<button type="submit" class=" w-[100px] text-white  transition duration-300 ease-in-out bg-green-600 hover:bg-green-700 focus:ring-4 focus:outline-none focus:ring-purple-300 dark:focus:ring-purple-800 font-semibold rounded-lg text-sm px-5 py-2.5 text-center me-2 mb-2  cursor-pointer">{{$category->product_category}}</button>


<input type="hidden" name="cat_name" value="{{ $category->product_category }}">

</form>
@endforeach

</div>
</div>

<!-- Categories -->



  @if (!request()->has('cat_name')  &&  !request()->has('search') )

<div class="w-full flex flex-col items-center">
    @foreach ($products as $categoryName => $categoryProducts)
        {{-- Wrapper to center both title and grid --}}
        
        <div class="w-full mb-8 flex flex-col items-center">
            <h2 class="text-2xl font-bold mb-4 text-gray-800 text-center">{{ $categoryName }}</h2>

<div class="w-[90%] grid  gap-3 grid-cols-2 sm:w-[70%]  sm:gap-4 sm:grid-cols-3  md:grid-cols-4 flex items-center sm:m-a   sm:pl-12  "> 
         
                @foreach ($categoryProducts->take(3) as $product)
       
          
           
            
                <a href="{{ route('product.view', $product->id) }}" class="block">
                    
                    <div class="w-full max-w-3xs h-[275px] border border-gray-700 p-3 rounded-md shadow-lg hover:shadow-2xl transition duration-300 ease-in-out hover:-translate-y-2 relative cursor-pointer">

                       <img src="{{ asset('uploads/' . $product->product_image) }}" class="w-full h-[60%] object-cover">


                        
                        <div class="grid gap-0 grid-cols-1 mt-1">
                            <div class="flex items-center">
                                <p class="truncate w-[80px]">
                                        {{ $product->product_name }}
                                    </p>

                                @if ($product->is_available)
                                    <div class="ml-2 border border-green-200 rounded-md bg-green-200 px-2">
                                        <p class="text-gray-900 font-medium">Available</p>
                                    </div>
                                @else
                                    <div class="ml-2 border border-red-200 rounded-md bg-red-200 px-2">
                                        <p class="text-gray-900 font-medium">Unavailable</p>
                                    </div>
                                @endif
                            </div>

                             <h1 class="font-medium" style="color: #f97316;">
    ₱{{ $product->current_price }} / {{ $product->product_unit }}
</h1>

                            <!--<p class="truncate w-[80px]">-->
                            <!--Store: {{ optional($product->store)->store_name ?? 'No Store' }}-->
                            <!--</p>-->

                            <!--<p class="truncate w-[100px]">-->
                            <!--    {{ optional($product->store)->store_address ?? '' }}-->
                            <!--</p>-->
                                                   
@php
$days = \Carbon\Carbon::parse($product->date_change_price)->diffForHumans();
@endphp

@if($product->price_change && $product->date_change_price && now()->toDateString() < $product->date_change_price)
<div class="mt-1 bg-orange-100 text-orange-700 text-xs px-2 py-1 rounded-md w-fit">
Price changes to ₱{{ $product->price_change }} {{ $days }}
</div>
@endif

                                            
                                            
                       
                        </div>
                    </div>
                    </a>
                @endforeach












                
                 {{-- Show "See More" card if there are more than 4 products --}}
                @if ($categoryProducts->count() > 2  && !request()->has('cat_name') )
                    <a href="{{ route('show.menu', ['cat_name' => $categoryName]) }}" class="block">
                        <div class="w-full max-w-3xs h-[275px] border border-dashed border-gray-500 p-3 rounded-md flex items-center justify-center shadow hover:shadow-xl hover:-translate-y-2 transition duration-300 cursor-pointer">
                            <span class="text-lg font-semibold text-gray-700">See More →</span>
                        </div>
                    </a>
                @endif
            </div>
        </div>
    @endforeach





</div>

@else







<div class="w-full flex flex-col items-center">


<div class="w-[90%] grid  gap-3 grid-cols-2 sm:w-[70%]  sm:gap-4 sm:grid-cols-3  md:grid-cols-4 flex items-center sm:m-a   sm:pl-12  "> 
         
                 @foreach ($categoryProducts->take(3) as $product)
       
          
           
            
                <a href="{{ route('product.view', $product->id) }}" class="block">
                    
                    <div class="w-full max-w-3xs h-[275px] border border-gray-700 p-3 rounded-md shadow-lg hover:shadow-2xl transition duration-300 ease-in-out hover:-translate-y-2 relative cursor-pointer">

                       <img src="{{ asset('uploads/' . $product->product_image) }}" class="w-full h-[60%] object-cover">


                        
                        <div class="grid gap-0 grid-cols-1 mt-1">
                            <div class="flex items-center">
                                <p class="truncate w-[80px]">
                                        {{ $product->product_name }}
                                    </p>

                                @if ($product->is_available)
                                    <div class="ml-2 border border-green-200 rounded-md bg-green-200 px-2">
                                        <p class="text-gray-900 font-medium">Available</p>
                                    </div>
                                @else
                                    <div class="ml-2 border border-red-200 rounded-md bg-red-200 px-2">
                                        <p class="text-gray-900 font-medium">Unavailable</p>
                                    </div>
                                @endif
                            </div>

                             <h1 class="font-medium" style="color: #f97316;">
    ₱{{ $product->current_price }} / {{ $product->product_unit }}
</h1>

                            <!--<p class="truncate w-[80px]">-->
                            <!--Store: {{ optional($product->store)->store_name ?? 'No Store' }}-->
                            <!--</p>-->

                            <!--<p class="truncate w-[100px]">-->
                            <!--    {{ optional($product->store)->store_address ?? '' }}-->
                            <!--</p>-->
                                                   
@php
$days = \Carbon\Carbon::parse($product->date_change_price)->diffForHumans();
@endphp

@if($product->price_change && $product->date_change_price && now()->toDateString() < $product->date_change_price)
<div class="mt-1 bg-orange-100 text-orange-700 text-xs px-2 py-1 rounded-md w-fit">
Price changes to ₱{{ $product->price_change }} {{ $days }}
</div>
@endif

                                            
                                            
                       
                        </div>
                    </div>
                    </a>
                @endforeach

    

            </div>
             <div class="mt-4">
           {{ $products->appends(request()->query())->links() }}

            </div>
            </div>






@endif

</x-userLayout>