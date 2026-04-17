<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

use App\Models\CartHistory;



class CartController extends Controller
{

public function store(Request $request)
{
    $userId = Auth::id();
    if (!$userId) {
        return back()->with('error', '⚠️ Please login first.');
    }

    $product = Product::with('store')->findOrFail($request->product_id);

    if (!$product->store) {
        return back()->with('error', '⚠️ This product has no store.');
    }

    $storeId = $product->store->id;
    $quantityToAdd = intval($request->quantity) ?: 1;

    DB::beginTransaction();
    try {
        $existing = Cart::where([
            'user_id' => $userId,
            'product_id' => $product->id,
            'store_id' => $storeId
        ])->first();

        if ($existing) {
            DB::rollBack();
            return back()->with('error', '⚠️ Product already in cart.');
        }

        Cart::create([
            'user_id' => $userId,
            'product_id' => $product->id,
            'store_id' => $storeId,
            'quantity' => $quantityToAdd
        ]);

        DB::commit();

        // ✅ Success message appears on the same page
        return back()->with('success', '✅ Successfully added to cart!');

    } catch (\Exception $e) {
        DB::rollBack();
        return back()->with('error', '⚠️ Something went wrong: ' . $e->getMessage());
    }
}

public function userCart(Request $request)
{
    $userID = Auth::id();

    $cartItems = Cart::with(['product.store'])
        ->where('user_id', $userID)
        ->where('pick_up', 0) // only show pick_up = 0 or false
        ->get(); // ✅ use get() instead of paginate()
        
        
        $pickItems = Cart::with(['product.store'])
        ->where('user_id', $userID)
        ->where('pick_up', 1) 
        ->get(); 

    return view('cart.userCart', [
        'cartItems' => $cartItems, 'pickItems' => $pickItems,
    ]);
}
public function update(Request $request, $id)
{
    $cartItem = Cart::where('id', $id)
        ->where('user_id', Auth::id())
        ->with('product') // load product for price
        ->firstOrFail();

    $requestedQty = (int) $request->quantity;
    $availableQty = $cartItem->product->product_qty ?? 0;

    // Ensure quantity is at least 1 and no more than available
    if ($requestedQty < 1) {
        $requestedQty = 1;
    } elseif ($requestedQty > $availableQty) {
        $requestedQty = $availableQty;
    }

    $cartItem->quantity = $requestedQty;
    $cartItem->save();

    return response()->json([
        'success' => true,
        'quantity' => $cartItem->quantity,
        'total' => $cartItem->quantity * ($cartItem->product->product_price ?? 0),
        'max_quantity' => $availableQty
    ]);
}

public function destroy($id)
{
    $cartItem = Cart::where('id', $id)
        ->where('user_id', Auth::id())
        ->firstOrFail();

    $cartItem->delete();

    return response()->json(['success' => true]);
}

public function setPickUp($id)
{
    $cartItem = Cart::with('product')->find($id);

    if (!$cartItem || $cartItem->user_id != Auth::id()) {
        return response()->json(['success' => false, 'message' => 'Cart item not found or unauthorized']);
    }

    $product = $cartItem->product;

    if (!$product) {
        return response()->json(['success' => false, 'message' => 'Product not found']);
    }

    // Check if cart quantity is valid
    if ($cartItem->quantity <= 0) {
        return response()->json([
            'success' => false,
            'message' => 'Quantity must be at least 1'
        ]);
    }

    // Check if enough stock
    if ($product->product_qty < $cartItem->quantity) {
        return response()->json([
            'success' => false,
            'message' => 'Not enough stock available'
        ]);
    }

    // Reduce product stock by cart quantity
    $product->product_qty -= $cartItem->quantity;

    $unavailableMessage = null;
    // If stock reaches 0, mark as unavailable
    if ($product->product_qty <= 0) {
        $product->product_qty = 0; // ensure no negative stock
        $product->is_available = 0; // mark unavailable
        $unavailableMessage = '⚠️ Product is now unavailable';
    }

    $product->save();

    // Mark cart item as pick-up AND reset cancel
    $cartItem->pick_up = 1;
    $cartItem->cancel = 0;
    $cartItem->save();

    $responseMessage = 'Pick-up updated, stock reduced, cancel reset';
    if ($unavailableMessage) {
        $responseMessage .= ' | ' . $unavailableMessage;
    }

    return response()->json([
        'success' => true,
        'message' => $responseMessage
    ]);
}




public function sellerOrders(Request $request)
{
    $sellerId = $request->user()->id;

    $orders = \App\Models\Cart::with(['product', 'user', 'store'])
        ->whereHas('store', function ($query) use ($sellerId) {
            $query->where('seller_id', $sellerId);
        })
        ->where('pick_up', 1) // 👈 added filter
        ->get();

    return response()->json($orders);
}



public function markPrepared($id)
{
    $cart = \App\Models\Cart::findOrFail($id);
    $cart->prepared = true;
    $cart->ready_for_pickup_at = now(); // set current date & time
    $cart->save();

    return response()->json([
        'message' => 'Marked as prepared',
        'ready_for_pickup_at' => $cart->ready_for_pickup_at
    ]);
}

public function markUnprepared($id)
{
    $cart = \App\Models\Cart::findOrFail($id);
    $cart->prepared = false;
    $cart->ready_for_pickup_at = null; // remove date & time
    $cart->save();

    return response()->json([
        'message' => 'Marked as NOT prepared'
    ]);
}

public function sellerOrdersPage(Request $request)
{
    $sellerId = auth()->id();
    $filter = $request->query('filter', 'all'); // default to 'all'

    $orders = \App\Models\Cart::with(['product', 'user', 'store'])
        ->whereHas('store', function ($query) use ($sellerId) {
            $query->where('seller_id', $sellerId);
        })
        ->whereHas('product');

    if ($filter === 'prepared') {
        $orders->where('pick_up', 1)
               ->where('prepared', 1)
               ->where('cancel', 0);
    } elseif ($filter === 'pending') {
        $orders->where('pick_up', 1)
               ->where('prepared', 0)
               ->where('cancel', 0);
    } elseif ($filter === 'cancelled') {
       
        $orders->where('cancel', 1);
    } else {
        
        $orders->where('pick_up', 1)
               ->where('cancel', 0);
    }

    $orders = $orders->get();

    return view('store.orders', compact('orders', 'filter'));
}
public function togglePrepared($id)
{
    $cart = \App\Models\Cart::findOrFail($id);

    // Check current status
    $previousPrepared = $cart->prepared;

    // Toggle the value
    $cart->prepared = !$cart->prepared;

    // Set or clear ready_for_pickup_at
    if (!$previousPrepared && $cart->prepared) {
        // Changed from 0 → 1: set the timestamp
        $cart->ready_for_pickup_at = now();
    } elseif ($previousPrepared && !$cart->prepared) {
        // Changed from 1 → 0: clear the timestamp
        $cart->ready_for_pickup_at = null;
    }

    $cart->save();

    return redirect()->back()->with('success', 'Order status updated');
}


public function cancelPickUp($id)
{
    try {
        $cartItem = Cart::with('product')->findOrFail($id);

        // Check ownership
        if ($cartItem->user_id != Auth::id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized']);
        }

        $product = $cartItem->product;

        if (!$product) {
            return response()->json(['success' => false, 'message' => 'Product not found']);
        }

        // Restore stock
        $product->product_qty += $cartItem->quantity;

        // If stock > 0, mark as available
        if ($product->product_qty > 0) {
            $product->is_available = 1;
        }

        $product->save();

        // Update cart item
        $cartItem->pick_up = 0;
        $cartItem->cancel = 1;
        $cartItem->prepared = 0; // reset prepared status
        $cartItem->ready_for_pickup_at = null; // <--- clear the ready time
        $cartItem->save();

        return response()->json([
            'success' => true,
            'message' => 'Pick-up canceled, stock restored, product available, prepared reset, ready time cleared'
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Server error: '.$e->getMessage()
        ], 500);
    }
}

   public function markReceivedApi($id)
    {
        // Wrap in transaction to ensure data integrity
        DB::transaction(function () use ($id) {
            $cart = Cart::findOrFail($id);

            // Ensure seller owns this cart
            if ($cart->store->seller_id != auth()->id()) {
                abort(403, 'Unauthorized');
            }

            // Transfer to cart_history
            CartHistory::create([
                'user_id'     => $cart->user_id,
                'product_id'  => $cart->product_id,
                'store_id'    => $cart->store_id,
                'quantity'    => $cart->quantity,
                'pick_up'     => $cart->pick_up,
                'prepared'    => $cart->prepared,
                'cancel'      => $cart->cancel,
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);

            // Delete original cart
            $cart->delete();
        });

        return response()->json([
            'success' => true,
            'message' => 'Cart marked as received and moved to history.'
        ]);
    }

public function markReceived($id)
{
    DB::transaction(function () use ($id) {
        $cart = Cart::findOrFail($id);

        // Ensure seller owns this cart
        if ($cart->store->seller_id != auth()->id()) {
            abort(403, 'Unauthorized');
        }

        // Save to cart_history
        CartHistory::create([
            'user_id'    => $cart->user_id,
            'product_id' => $cart->product_id,
            'store_id'   => $cart->store_id,
            'quantity'   => $cart->quantity,
            'pick_up'    => $cart->pick_up,
            'prepared'   => $cart->prepared,
            'cancel'     => $cart->cancel,
            'created_at' => $cart->created_at,
            'updated_at' => now(),
        ]);

        // Delete from carts
        $cart->delete();
    });

    return redirect()->back()->with('success', 'Cart marked as received and moved to history.');
}
}