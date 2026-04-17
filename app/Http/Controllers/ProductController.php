<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Recipe;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth; // Optional if you prefer Auth::id()
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;
class ProductController extends Controller
{
  
     public function addItems()
     {

        return view("product.addItems");
        
     }

public function storeItems(Request $request)
{
    $request->validate([
        'product_name'        => 'required|max:40|min:2',
        'product_category'    => 'required|max:100',
        'product_price'       => 'required|numeric|gt:0|max:9999999999',
        'product_qty'         => 'nullable|numeric|gt:0|max:999999',
        'product_freshness'   => 'required|max:20|min:2',
        'product_unit'        => 'required|in:kg,pc,bottle,pack,bundle,dozen',
        'product_description' => 'nullable|string|max:1000',
        'harvest_date'        => 'nullable|date',
        'deliver_availability'=> 'nullable|boolean',
        'pick_up_availability'=> 'nullable|boolean',
        'product_image'       => 'required|image|mimes:jpg,jpeg,png,gif|max:15000',
        'time_start' => 'required|date_format:H:i',
        'time_stop'  => 'required|date_format:H:i|after:time_start',
    ]);

    $filePath = null;

    if ($request->hasFile('product_image')) {
        $file = $request->file('product_image');

        // Same naming as API (force jpg)
        $filename = str_replace(' ', '-', strtolower($request->product_name))
                    . '_' . time() . '.jpg';

        // Intervention Image (same as API)
        $manager = new ImageManager(Driver::class);

        $image = $manager->read($file)
            ->scale(width: 1200)
            ->toJpeg(75);

        $filePath = 'product_images/' . $filename;

        Storage::disk('public')->put($filePath, (string) $image);
    }

    $product = Product::create([
        'product_name'         => $request->product_name,
        'product_category'     => $request->product_category,
        'product_price'        => $request->product_price,
        'product_unit'         => $request->product_unit,
        'product_freshness'    => $request->product_freshness,
        'product_qty'          => $request->product_qty ?? 1,
        'product_image'        => $filePath,
        'harvest_date'         => $request->harvest_date,
        'product_description'  => $request->product_description,
        'deliver_availability' => $request->deliver_availability ?? 1,
        'pick_up_availability' => $request->pick_up_availability ?? 1,
        'time_start'           => $request->time_start,
        'time_stop'            => $request->time_stop,
        'seller_id'            => Auth::id(),
    ]);

    if ($product) {
        return redirect()
            ->route('user.sellView')
            ->with('success', "The product {$product->product_name} was added successfully.");
    }

    return back()
        ->withInput()
        ->with('error', 'Failed to store the product.');
}
     
     public function destroyItems($id)
     {
           $productChosen=Product::find($id);
    if ($productChosen) {
          if (
            $productChosen->product_image &&
            Storage::disk('public')->exists($productChosen->product_image)
        ) {
            Storage::disk('public')->delete($productChosen->product_image);
        }

        $productChosen->delete();
       return redirect()->route('user.sellView')
            ->with('success', "The Product was deleted successfully.");
    }

    return redirect()->route('user.sellView')->with('error', 'Failed to Delete.');
     }

     public function editItems($id)
     {
             $productChosen=Product::find($id);
             


             
    if ($productChosen) {
  

     return view('product.editItems', [
    'products' => $productChosen,
    ]);


    }}
  public function UpdateItems(Request $request, $id)
{
    $product = Product::find($id);

    if (!$product) {
        return back()->withInput()->with('error', 'Product not found.');
    }

    $request->merge([
        'time_start' => substr($request->time_start, 0, 5),
        'time_stop'  => substr($request->time_stop, 0, 5),
    ]);

    if($request->time_start) $request->time_start = substr($request->time_start, 0, 5);
    if($request->time_stop)  $request->time_stop  = substr($request->time_stop, 0, 5);

    $request->validate([
        'product_name'        => 'required|max:45|min:2',
        'product_category'    => 'required|max:100',
        'product_price'       => 'required|numeric|gt:0|max:9999999999',
        'product_qty'         => 'nullable|numeric|gt:0|max:999999',
        'product_freshness'   => 'required|max:20|min:2',
        'product_unit'        => 'required|in:kg,pc,bottle,pack,bundle,dozen',
        'product_description' => 'nullable|string|max:1000',
        'harvest_date'        => 'nullable|date',
        'deliver_availability'=> 'nullable|boolean',
        'pick_up_availability'=> 'nullable|boolean',
        'time_start'          => 'required|date_format:H:i',
        'time_stop'           => 'required|date_format:H:i|after:time_start',
        
    ]);

$request->merge([
    'price_change' => $request->price_change ?: null,
    'date_change_price' => $request->date_change_price ?: null,
]);
    $product->product_name         = $request->product_name;
    $product->product_category     = $request->product_category;
    $product->product_price        = $request->product_price;
    $product->product_unit         = $request->product_unit;
    $product->product_freshness    = $request->product_freshness;
    $product->product_qty          = $request->product_qty ?? $product->product_qty;
    $product->harvest_date         = $request->harvest_date;
    $product->product_description  = $request->product_description;
    $product->deliver_availability = $request->deliver_availability ?? $product->deliver_availability;
    $product->pick_up_availability = $request->pick_up_availability ?? $product->pick_up_availability;
    $product->time_start           = $request->time_start;
    $product->time_stop            = $request->time_stop;
    $product->price_change      = $request->price_change;
$product->date_change_price = $request->date_change_price;

    

    $product->is_available = (int) $request->product_availability;

    $product->save();

    return redirect()
        ->route('user.sellView')
        ->with('success', "The product {$product->product_name} was updated successfully.");
}


    public function UpdateItemsImage(Request $request, $id)
    {

          $request->validate([
        'product_image' => 'required|image|max:2048', // max 2MB
    ]);


    $product = Product::findOrFail($id);


    if ($product->product_image && Storage::disk('public')->exists($product->product_image)) {
        Storage::disk('public')->delete($product->product_image);
    }

 
    $path = $request->file('product_image')->store('product_images', 'public');

    
    $product->product_image = $path;
    $product->save();

    return back()->with('success', 'Product image updated successfully!');
      
    }

public function view($id)
{
    // Load product with store relation
    $product = Product::with('store')->find($id);

    if (!$product) {
        abort(404, 'Product not found');
    }

    return view('product.view', [
        'product' => $product, // singular
    ]);
}
  


public function storeItemsApi(Request $request)
{
    try {
        // Make product_qty optional
        $request->validate([
            'product_name'        => 'required|max:175|min:2',
            'product_category'    => 'required|max:100',
            'product_price'       => 'required|numeric|gt:0|max:9999999999',
            'product_qty'         => 'nullable|numeric|gt:0|max:999999', // changed from required
            'product_freshness'   => 'required|max:20|min:2',
            'product_unit'        => 'required|in:kg,pc,bottle,pack,bundle,dozen',
            'product_description' => 'nullable|max:1000',
            'harvest_date'        => 'nullable|date',
            'deliver_availability'=> 'nullable|boolean',
            'pick_up_availability'=> 'nullable|boolean',
            'product_image'       => 'required|image|mimes:jpg,jpeg,png,gif|max:15000',
            'time_stop'           => 'nullable|date_format:H:i|after:time_start',
            'product_image'       => 'required|image|mimes:jpg,jpeg,png,gif|max:15000',
        ]);

        $filePath = null;

        if ($request->hasFile('product_image')) {
            $file = $request->file('product_image');

            // Normalize filename (always .jpg after compression)
            $filename = str_replace(' ', '-', strtolower($request->product_name))
                        . '_' . time() . '.jpg';

            // Initialize Intervention v3 with GD driver
            $manager = new ImageManager(Driver::class);

            // Read, resize, and compress
            $image = $manager->read($file)
                ->scale(width: 1200)   // resize to max width 1200px
                ->toJpeg(75);          // compress to JPEG, 75% quality

            // Save to storage/app/public/product_images
            $filePath = 'product_images/' . $filename;
            Storage::disk('public')->put($filePath, (string) $image);
        }

        // Create product
        $product = Product::create([
            'product_name'         => $request->product_name,
            'product_category'     => $request->product_category,
            'product_price'        => $request->product_price,
            'product_unit'         => $request->product_unit,
            'product_freshness'    => $request->product_freshness,
           'product_qty' => $request->product_qty ?? 1, // default to 1

            'product_image'        => $filePath,
            'harvest_date'         => $request->harvest_date,
            'product_description'  => $request->product_description,
            'deliver_availability' => $request->deliver_availability ?? 1,
            'pick_up_availability' => $request->pick_up_availability ?? 1,
            'time_start'           => $request->time_start,
            'time_stop'            => $request->time_stop,
            'seller_id'            => Auth::id(),
        ]);

        return response()->json([
            'status'  => 'success',
            'message' => "The product {$product->product_name} was added successfully.",
            'product' => $product
        ], 201);

    } catch (\Illuminate\Validation\ValidationException $e) {
        return response()->json([
            'status' => 'error',
            'errors' => $e->errors()
        ], 422);
    } catch (\Exception $e) {
        return response()->json([
            'status'  => 'error',
            'message' => $e->getMessage()
        ], 500);
    }
}
public function editItemsApi($id)
{
    $product = Product::find($id);

    if ($product) {
        // make sure product_image is a full URL
        if ($product->product_image) {
            $product->product_image = url('uploads/' . $product->product_image);
        }

        return response()->json([
            'Status'  => 'success',
            'productSingle' => $product
        ], 200);
    }

    return response()->json([
        'Status'  => 'error',
        'productSingle' => 'Product not found'
    ], 404);
}

public function updateItemsApi(Request $request, $id)
{
    $product = Product::find($id);

    if (!$product) {
        return response()->json([
            'Status' => 'error',
            'message' => 'Product not found'
        ], 404);
    }

    try {

       
        $request->merge([
    'price_change' => is_numeric($request->price_change)
        ? $request->price_change
        : null,

    'date_change_price' => (!empty($request->date_change_price) &&
        $request->date_change_price !== 'null' &&
        $request->date_change_price !== 'null')
        ? $request->date_change_price
        : null,
]);




        // 🔥 Validation
        $request->validate([
            'product_name' => 'required|max:175|min:2',
            'product_price' => 'required|numeric|gt:0|max:9999999999',
            'price_change' => 'nullable',
            'date_change_price' => 'nullable',
            'product_qty' => 'required|numeric|gte:0',
            'product_freshness' => 'required|max:20|min:2',
            'product_description' => 'nullable|max:2005',
            'time_start' => 'required|date_format:H:i',
            'time_stop' => 'required|date_format:H:i',
            'product_image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:15000'
        ]);

        // 🔥 Handle image upload first
        if ($request->hasFile('product_image')) {

            // Delete old image
            if ($product->product_image && Storage::disk('public')->exists($product->product_image)) {
                Storage::disk('public')->delete($product->product_image);
            }

            $file = $request->file('product_image');

            $filename = str_replace(' ', '-', strtolower($request->product_name))
                        . '_' . time() . '.jpg';

            try {
                $manager = new ImageManager(Driver::class);

                $image = $manager->read($file)
                    ->scale(width: 1200)
                    ->toJpeg(75);

                $filePath = 'product_images/' . $filename;

                Storage::disk('public')->put($filePath, (string) $image);

                $product->product_image = $filePath;

            } catch (\Exception $e) {
                return response()->json([
                    'Status' => 'error',
                    'message' => 'Image upload failed: ' . $e->getMessage(),
                ], 500);
            }
        }

        // 🔥 Update fields
        $product->product_name = $request->product_name;
        $product->product_category = $request->product_category;
        $product->product_price = $request->product_price;
        $product->product_qty = $request->product_qty;
        $product->product_unit = $request->product_unit;
        $product->product_freshness = $request->product_freshness;
        $product->harvest_date = $request->harvest_date;
        $product->product_description = $request->product_description;
        $product->time_start = $request->time_start;
        $product->time_stop = $request->time_stop;

        // 🔥 Optional fields
        $product->price_change = $request->filled('price_change')
            ? $request->price_change
            : null;

        $product->date_change_price = $request->filled('date_change_price')
            ? $request->date_change_price
            : null;

        $product->is_available = (int) $request->product_availability;

        $product->save();

    } catch (\Illuminate\Validation\ValidationException $e) {

        // 🔥 Return ALL validation errors
        return response()->json([
            'Status' => 'error',
            'message' => 'Validation failed',
            'errors' => $e->validator->errors()
        ], 422);

    } catch (\Exception $e) {

        return response()->json([
            'Status' => 'error',
            'message' => 'Server error: ' . $e->getMessage()
        ], 500);
    }

    return response()->json([
        'Status' => 'success',
        'message' => "The product {$product->product_name} was updated successfully.",
        'productSingle' => $product,
        'image_url' => $product->product_image
            ? asset('storage/' . $product->product_image)
            : null
    ], 200);
}



public function destroyItemsApi($id)
{
    $product = Product::find($id);

    if (!$product) {
        return response()->json([
            'Status' => 'error',
            'message' => 'Product not found'
        ], 404);
    }

    // delete image if exists
    if ($product->product_image && Storage::disk('public')->exists($product->product_image)) {
        Storage::disk('public')->delete($product->product_image);
    }

    // delete product
    $product->delete();

    return response()->json([
        'Status' => 'success',
        'message' => "The product was deleted successfully."
    ], 200);
}



public function updateAvailability(Request $request, $id)
{
    $product = Product::find($id);

    if (!$product) {
        return response()->json([
            'Status' => 'error',
            'message' => 'Product not found'
        ], 404);
    }

    // Validate that is_available is present and is a boolean (or 0/1)
    $request->validate([
        'is_available' => 'required|boolean'
    ]);

    $product->is_available = $request->is_available ? 1 : 0;
    $product->save();

    return response()->json([
        'Status' => 'success',
        'message' => 'Availability updated successfully.',
        'product' => $product
    ], 200);
}

public function saveRecipe(Request $request)
{
    $request->validate([
        'recipe' => 'required'
    ]);

    $title = $request->title;

    // If no title, generate from first line
    if (!$title) {
        $lines = explode("\n", $request->recipe);
        $title = substr($lines[0], 0, 50); // first 50 chars
    }

    Recipe::create([
        'user_id' => auth()->id(),
        'title' => $title,
        'recipe' => $request->recipe
    ]);

    return response()->json([
        'success' => true
    ]);
}



}
