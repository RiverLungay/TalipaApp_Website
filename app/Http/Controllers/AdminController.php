<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;    
use App\Models\Product;   
use App\Models\Store;
class AdminController extends Controller
{
    public function adminMenu()
    {
        $totalVendors = User::where('is_seller', 1)->count();
        $totalBuyers = User::where('is_seller', 0)->count();
        $totalProducts = Product::count();

        $productsByCategory = Product::selectRaw('product_category, COUNT(*) as total')
            ->groupBy('product_category')
            ->get();

        return view('admin.menu', compact(
            'totalVendors',
            'totalBuyers',
            'totalProducts',
            'productsByCategory'
        ));
    }
    
    
    
    public function userManage()
{
    // Get users ordered by latest and paginate (10 per page)
    $users = User::orderBy('created_at', 'desc')->paginate(10);

    return view('admin.userManage', compact('users'));
}


public function updateUser(Request $request, User $user)
{
    $validated = $request->validate([
        'f_name' => 'required|string|max:255',
        'l_name' => 'required|string|max:255',
        'phone_number' => 'nullable|string|max:20',
        'address_line_1' => 'nullable|string|max:255',
        'address_line_2' => 'nullable|string|max:255',
        'city' => 'nullable|string|max:255',
        'state' => 'nullable|string|max:255',
        'postal_code' => 'nullable|string|max:20',
        'country' => 'nullable|string|max:255',
    ]);

    $user->update($validated);

    return redirect()->back()->with('success', 'User updated successfully.');
}











public function storeManage()
{
    $stores = Store::with('seller')
        ->latest()
        ->paginate(10);

    return view('admin.storeManage', compact('stores'));
}








 public function toggleApprove(Store $store)
    {
        $store->is_approved = !$store->is_approved;
        $store->save();

        return back()->with('success', 'Store approval updated.');
    }

    public function toggleOpen(Store $store)
    {
        $store->store_open = !$store->store_open;
        $store->save();

        return back()->with('success', 'Store open status updated.');
    }









//product

public function productManage(Request $request)
{
    $search = $request->search;

    $products = Product::when($search, function($query) use ($search){
        $query->where('product_name','like',"%$search%");
    })->latest()->paginate(10);

    return view('admin.productManage', compact('products','search'));
}




public function productShow($id)
{
    $product = Product::findOrFail($id);

    return view('admin.productManage.show', compact('product'));
}

public function productEdit($id)
{
    $product = Product::findOrFail($id);

    return view('admin.productManage.edit', compact('product'));
}

public function productUpdate(Request $request, $id)
{
    $product = Product::findOrFail($id);

    $request->validate([
        'product_name' => 'required',
        'price' => 'required',
    ]);

    $data = $request->all();

    if($request->hasFile('product_image')){

        if(
            $product->product_image &&
            Storage::disk('public')->exists($product->product_image)
        ){
            Storage::disk('public')->delete($product->product_image);
        }

        $path = $request->file('product_image')->store('products','public');
        $data['product_image'] = $path;
    }

    $product->update($data);

    return redirect()->route('admin.productManage')
    ->with('success','Product updated successfully.');
}

public function productDestroy($id)
{
    $product = Product::find($id);

    if ($product) {

        if (
            $product->product_image &&
            Storage::disk('public')->exists($product->product_image)
        ) {
            Storage::disk('public')->delete($product->product_image);
        }

        $product->delete();

        return redirect()->route('admin.productManage')
        ->with('success', 'Product deleted successfully.');
    }

    return redirect()->route('admin.productManage')
    ->with('error', 'Delete failed.');
}
}