<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ApiController extends Controller
{
public function fastSearchApi(Request $request)
{
    $search  = $request->input('search');
    $userLat = $request->input('latitude');
    $userLng = $request->input('longitude');
    $radius  = 20; 

    $userId  = Auth::id();
    if (!$search) {
        return response()->json(['stores' => []]);
    }

    $words = explode(' ', $search);

    $products = Product::query()
        ->where('is_available', 1) 
        ->when($userId, function ($q) use ($userId) {

            $q->where('seller_id', '!=', $userId);
        })
        ->where(function ($q) use ($words) {
            foreach ($words as $word) {
                $q->orWhere('product_name', 'LIKE', "%{$word}%");
            }
        })
        ->get();

    $grouped = $products->groupBy('seller_id');

    $stores = Store::whereIn('seller_id', $grouped->keys())->get();

    if ($userLat && $userLng) {
        $stores = $stores->filter(function ($store) use ($userLat, $userLng, $radius) {
            $distance = $this->getDistance($userLat, $userLng, $store->latitude, $store->longitude);
            $store->distance = round($distance, 2);
            return $distance <= $radius;
        })->sortBy('distance')->values();
    }

    $stores->each(function ($store) use ($grouped) {
        $store->matched_products = $grouped->get($store->seller_id)->map(function ($product) {
            return [
                'id' => $product->id,
                'product_name' => $product->product_name,
                'price' => $product->product_price,
                'description' => $product->product_description,
                'image_url' => $product->product_image
                    ? asset('uploads/' . $product->product_image)
                    : null,
                    'product_qty' => $product->product_qty ?? 0, 
                    'product_unit' => $product->product_unit ?? null, 
            ];
        }) ?? collect();
        $store->store_address = $store->store_address ?? "-";
    });

    return response()->json([
        'stores' => $stores,
        'search' => $search
    ]);
}

private function getDistance($lat1, $lon1, $lat2, $lon2)
{
    $earth = 6371; 

    $latDelta = deg2rad($lat2 - $lat1);
    $lonDelta = deg2rad($lon2 - $lon1);

    $a = sin($latDelta/2) ** 2 +
         cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
         sin($lonDelta/2) ** 2;

    return $earth * 2 * atan2(sqrt($a), sqrt(1-$a));
}
public function describeUploadedImage_droid(Request $request)
{
    if (!$request->hasFile('image')) {
        return response()->json(['error' => 'No image uploaded'], 400);
    }

    try {
        $image = $request->file('image');
        $imageData = base64_encode(file_get_contents($image->getRealPath()));

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . env('OPENAI_API_KEY'),
            'Content-Type'  => 'application/json',
        ])->post('https://api.openai.com/v1/chat/completions', [
            'model' => 'gpt-4o-mini',
            'messages' => [
                [
                    'role' => 'system',
                    'content' => "You are an expert image classifier for real-world objects.
Always identify the **specific object or item** in the image (e.g., 'pork chop', 'apple', 'motorcycle').
Avoid vague answers like 'meat', 'food', or 'object'.
Never respond with unsafe or irrelevant words such as 'poison', 'drug', 'toxic', 'deadly', or anything abstract.
If unsure, respond with 'Unknown'.
Always respond strictly in JSON format: {\"object\": \"name of object\"} — no extra text."
                ],
                [
                    'role' => 'user',
                    'content' => [
                        [
                            'type' => 'text',
                            'text' => "Identify the specific object in this image (like 'pork chop' or 'apple').
Respond ONLY in JSON: {\"object\":\"object name\"}"
                        ],
                        [
                            'type' => 'image_url',
                            'image_url' => ['url' => 'data:image/png;base64,' . $imageData]
                        ],
                    ],
                ],
            ],
        ]);

        if (!$response->successful()) {
            return response()->json(['error' => 'Failed to contact OpenAI'], 500);
        }

        $data = $response->json();
        $raw = $data['choices'][0]['message']['content'] ?? '';
        $jsonStart = strpos($raw, '{');
        $jsonEnd = strrpos($raw, '}');

        if ($jsonStart === false || $jsonEnd === false) {
            return response()->json(['object' => 'Unknown']);
        }

        $jsonCandidate = substr($raw, $jsonStart, $jsonEnd - $jsonStart + 1);
        $parsed = json_decode($jsonCandidate, true);

        $object = $parsed['object'] ?? 'Unknown';
        $object = trim(strtolower($object));

        $banned = ['poison', 'drug', 'toxic', 'deadly', 'weapon', 'unknown', 'object', 'food', 'meat'];
        if (in_array($object, $banned)) {
            $object = 'Unknown';
        }

        return response()->json(['object' => $object]);

    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
}

public function describeUploadedImageDish_droid(Request $request)
{
    if (!$request->hasFile('image')) {
        return response()->json(['error' => 'No image uploaded'], 400);
    }

    try {
        $image = $request->file('image');
        $imageData = base64_encode(file_get_contents($image->getRealPath()));

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . env('OPENAI_API_KEY'),
            'Content-Type'  => 'application/json',
        ])->post('https://api.openai.com/v1/chat/completions', [
            'model' => 'gpt-4o-mini',
            'messages' => [
                [
                    'role' => 'system',
                    'content' => 'You are a culinary expert trained to identify dishes from around the world.
If the food looks like a Filipino dish, identify it by its local name (e.g., "Tinolang Manok" instead of "chicken soup").
If it’s a common Western dish, use its most specific name (e.g., "Spaghetti Bolognese" instead of "pasta").
Always respond ONLY in JSON format: {"dish": "Dish name"} — no explanations, no extra text.'
                ],
                [
                    'role' => 'user',
                    'content' => [
                        [
                            'type' => 'text',
                            'text' => "Identify the dish in this image as specifically as possible (use local or regional names like 'Tinolang Manok' instead of 'chicken soup').
Respond ONLY in JSON: {\"dish\":\"Dish name\"}"
                        ],
                        [
                            'type' => 'image_url',
                            'image_url' => ['url' => 'data:image/png;base64,' . $imageData]
                        ],
                    ],
                ],
            ],
        ]);

        if (!$response->successful()) {
            return response()->json(['error' => 'Failed to contact OpenAI'], 500);
        }

        $data = $response->json();
        $raw = $data['choices'][0]['message']['content'] ?? '';

        $jsonStart = strpos($raw, '{');
        $jsonEnd = strrpos($raw, '}');

        if ($jsonStart === false || $jsonEnd === false) {
            return response()->json(['object' => 'Unknown']);
        }

        $jsonCandidate = substr($raw, $jsonStart, $jsonEnd - $jsonStart + 1);
        $parsed = json_decode($jsonCandidate, true);

        if (!is_array($parsed) || !isset($parsed['dish'])) {
            return response()->json(['object' => 'Unknown']);
        }

        return response()->json([
            'object' => trim($parsed['dish'])
        ]);

    } catch (\Exception $e) {
        return response()->json(['error' => 'Server error: ' . $e->getMessage()], 500);
    }
}

public function describeUploadedAudio_droid(Request $request)
{

    if (!$request->hasFile('audio')) {
        return response()->json(['error' => 'No audio uploaded'], 400);
    }

    $audio = $request->file('audio');

    if (!$audio->isValid()) {
        return response()->json(['error' => 'Invalid audio file'], 400);
    }

    $audioPath = $audio->getRealPath();

    try {

        $transcription = Http::withHeaders([
            'Authorization' => 'Bearer ' . env('OPENAI_API_KEY'),
        ])
        ->attach(
            'file',
            file_get_contents($audioPath),
            $audio->getClientOriginalName()
        )
        ->post('https://api.openai.com/v1/audio/transcriptions', [
            'model' => 'whisper-1',
            'language' => 'en', 

        ]);

        if (!$transcription->successful()) {
            return response()->json([
                'error' => 'Transcription failed',
                'details' => $transcription->json()
            ], 500);
        }

        $recognizedText = trim($transcription->json()['text'] ?? '');

        if (empty($recognizedText)) {
            return response()->json(['error' => 'No text recognized from audio'], 400);
        }

        $recognizedText = preg_replace('/[.,!?]+$/', '', $recognizedText);

        $systemPrompt = "You are a chef assistant that understands only English and Filipino (Tagalog). " .
            "Your task is to extract ONLY the name of the food or dish mentioned in the text. " .
            "Do NOT include any verbs, pronouns, or extra words like 'I want', 'gusto ko', 'please', etc. " .
            "Return ONLY the dish name in JSON format, e.g. {\"dish\": \"Adobo\"}. " .
            "If multiple dishes are mentioned, return only the main one. " .
            "If no dish is mentioned, return {\"dish\": \"unknown\"}. " .
            "Respond strictly in JSON — no explanations.";

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . env('OPENAI_API_KEY'),
            'Content-Type'  => 'application/json',
        ])->post('https://api.openai.com/v1/chat/completions', [
            'model' => 'gpt-4o-mini',
            'messages' => [
                [
                    'role' => 'system',
                    'content' => $systemPrompt,
                ],
                [
                    'role' => 'user',
                    'content' => "Recognized speech: \"$recognizedText\". Extract only the food or dish name.",
                ],
            ],
        ]);

        if (!$response->successful()) {
            return response()->json([
                'error' => 'GPT analysis failed',
                'details' => $response->json()
            ], 500);
        }

        $result = $response->json();
        if (isset($result['choices'][0]['message']['content'])) {
            $result['choices'][0]['message']['content'] = preg_replace('/[.,!?]+$/', '', $result['choices'][0]['message']['content']);
        }

        return response()->json([
            'transcription' => $recognizedText,
            'result' => $result,
        ]);

    } catch (\Exception $e) {
        return response()->json(['error' => 'Server error', 'details' => $e->getMessage()], 500);
    }
}

public function describeDish_droid(Request $request)
{
    $dish = trim($request->input('dish'));
    $language = $request->input('language', 'en'); 

    if (empty($dish)) {
        return response()->json([
            'dish' => 'Unknown',
            'ingredients' => []
        ], 400);
    }

    $contentLanguage = strtolower($language) === 'tl'
        ? 'Filipino (Tagalog)'
        : 'English';

    try {

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . env('OPENAI_API_KEY'),
            'Content-Type' => 'application/json',
        ])->post('https://api.openai.com/v1/chat/completions', [

            'model' => 'gpt-4o-mini',

            'messages' => [
                [
                    'role' => 'system',
                    'content' => "You are a culinary AI.

Only describe edible dishes or prepared foods meant for human consumption.
Reject anything that is not a valid dish, meal, or edible food.

Always respond in PURE JSON only.
Never include explanations, markdown, or extra text."
                ],

                [
                    'role' => 'user',
                    'content' => "Describe the dish \"$dish\" and return JSON ONLY using this exact structure:

{
    \"dish\": \"Dish name\",
    \"ingredients\": [\"ingredient1\", \"ingredient2\"]
}

Rules:
- Output ALL ingredient names in $contentLanguage.
- If '$dish' is not a real or edible food, return:
  {\"dish\":\"Unknown\",\"ingredients\":[]}
- List only main natural ingredients.
- No brands
- No measurements
- No adjectives
- No cooking steps
- No sauces or spices unless essential"
                ],
            ],
        ]);

        if (!$response->successful()) {
            return response()->json([
                'dish' => 'Unknown',
                'ingredients' => []
            ], 500);
        }

        $data = $response->json();
        $answer = $data['choices'][0]['message']['content'] ?? '{}';

        $parsed = json_decode($answer, true);

        if (!is_array($parsed) && preg_match('/\{.*\}/s', $answer, $match)) {
            $parsed = json_decode($match[0], true);
        }

        if (!is_array($parsed) || !isset($parsed['dish'])) {
            $parsed = [
                'dish' => 'Unknown',
                'ingredients' => []
            ];
        }

        if (isset($parsed['ingredients']) && is_array($parsed['ingredients'])) {

            $parsed['ingredients'] = array_values(
                array_unique(
                    array_filter(
                        array_map('trim', $parsed['ingredients'])
                    )
                )
            );

        } else {
            $parsed['ingredients'] = [];
        }

        $forbidden = [
            'drug',
            'poison',
            'chemical',
            'toxic',
            'medicine',
            'tablet',
            'pill',
            'detergent',
            'object'
        ];

        $isForbidden = collect($forbidden)->contains(function ($word) use ($dish) {
            return stripos($dish, $word) !== false;
        });

        if ($isForbidden || strtolower($parsed['dish']) === 'unknown') {
            $parsed = [
                'dish' => 'Unknown',
                'ingredients' => []
            ];
        }

        return response()->json($parsed);

    } catch (\Exception $e) {

        return response()->json([
            'dish' => 'Unknown',
            'ingredients' => [],
            'error' => $e->getMessage(),
        ], 500);
    }
}

public function storeCart_droid(Request $request)
{
    $userId = Auth::id();
    Log::info('Add to cart request: '.json_encode($request->all()));
    Log::info('User ID: '.$userId);

    if (!$userId) {
        return response()->json(['success' => false, 'message' => 'User not authenticated'], 401);
    }

    $cartItem = Cart::where('user_id', $userId)
        ->where('product_id', $request->product_id)
        ->where('store_id', $request->store_id)
        ->first();

    if ($cartItem) {

        return response()->json([
            'success' => false,
            'message' => 'This product is already in your cart'
        ], 400);
    }

    $cartItem = Cart::create([
        'user_id' => $userId,
        'product_id' => $request->product_id,
        'store_id' => $request->store_id,
        'quantity' => $request->quantity ?? 1,
    ]);

    return response()->json(['success' => true, 'cart' => $cartItem], 200);
}

public function userCart_droid(Request $request)
{
    $userID = Auth::id();
    $pickUp = $request->pick_up ?? 0;

    $cartItems = Cart::with(['product', 'store'])
    ->where('user_id', $userID)
    ->where('pick_up', $pickUp)
    ->get()

    ->map(function ($cart) {
        $product = $cart->product;
        $store = $cart->store;

        return [
            'id' => $cart->id,
            'product_id' => $product->id ?? null,
            'product_name' => $product->product_name ?? '',
            'product_price' => $product->product_price ?? $product->price ?? 0,
            'product_qty' => $product->product_qty ?? 0, 
            'is_available' => $product->is_available ?? 1, 
            'price_change' => $product->price_change,
            'date_change_price' => $product->date_change_price,

            'product_image' => isset($product->product_image)
                ? asset('uploads/' . $product->product_image)
                : null,
                
            'quantity' => $cart->quantity,
            'total_price' => (($product->product_price ?? $product->price ?? 0) * $cart->quantity),

            'latitude' => $store->latitude ?? 0,
            'longitude' => $store->longitude ?? 0,

            'store_id' => $store->id ?? $cart->store_id,
            'store_name' => $store->store_name ?? 'Unknown Store',
            'pick_up' => $cart->pick_up,
        'cancel' => $cart->cancel,
        'prepared' => $cart->prepared,
        ];
    });

    $grandTotal = $cartItems->sum('total_price');

    return response()->json([
        'success' => true,
        'cart' => $cartItems,
        'grand_total' => $grandTotal
    ]);
}

public function updateCart_droid(Request $request, $id)
{
    try {
        $user = $request->user(); 

        $cart = Cart::with('product')
            ->where('id', $id)
            ->where('user_id', $user->id)
            ->first();

        if (!$cart) {
            return response()->json(['success' => false, 'message' => 'Cart item not found'], 404);
        }

        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $cart->quantity = $request->quantity;
        $cart->save();

        $product = $cart->product;
        $total_price = ($product->product_price ?? 0) * $cart->quantity;

        return response()->json([
            'success' => true,
            'quantity' => $cart->quantity,
            'product_price' => $product->product_price ?? 0,
            'total_price' => $total_price
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}

public function deleteCart_droid($id)
{
    $cartItem = Cart::where('id', $id)
        ->where('user_id', Auth::id())
        ->firstOrFail();
    $cartItem->delete();

    return response()->json(['success' => true]);
}
public function info(Request $request)
{
    if (!$request->user()) {
        return response()->json(['message' => 'Unauthorized'], 401);
    }

    return response()->json($request->user());
}

  public function showStore()
    {
        $store = Store::where('seller_id', Auth::id())->first();

        if (!$store) {
            return response()->json([
                'message' => 'Store not found'
            ], 404);
        }

        return response()->json($store, 200);
    }

    public function updateStore(Request $request)
    {
        $store = Store::where('seller_id', Auth::id())->first();

        if (!$store) {
            return response()->json([
                'message' => 'Store not found'
            ], 404);
        }

        $validated = $request->validate([
            'store_name'        => 'required|string|max:255',
            'store_phoneNumber'=> 'nullable|string|min:10|max:20|regex:/^[\d\s\+\-]+$/',
            'store_address'    => 'nullable|string|max:255',
            'store_postalCode' => 'nullable|string|max:20',
            'store_city'       => 'nullable|string|max:100',
            'store_state'      => 'nullable|string|max:100',
            'store_email'      => 'required|email|unique:stores,email,' . $store->id,
            'latitude'         => 'required|numeric|between:-90,90',
            'longitude'        => 'required|numeric|between:-180,180',
        ]);

        $store->update([
            'store_name'    => $validated['store_name'],
            'phone_number'  => $validated['store_phoneNumber'] ?? null,
            'email'         => $validated['store_email'],
            'store_address' => $validated['store_address'],
            'postal_code'   => $validated['store_postalCode'],
            'city'          => $validated['store_city'],
            'state'         => $validated['store_state'],
            'latitude'      => $validated['latitude'],
            'longitude'     => $validated['longitude'],
        ]);

        return response()->json([
            'message' => 'Store updated successfully',
            'store'   => $store
        ], 200);
    }

   public function setPickUpApi(Request $request, $id)
{
    $cartItem = Cart::with('product')->find($id);

    if (!$cartItem || $cartItem->user_id != Auth::id()) {
        return response()->json([
            'success' => false,
            'message' => 'Cart item not found or unauthorized'
        ]);
    }

    $product = $cartItem->product;

    if (!$product) {
        return response()->json([
            'success' => false,
            'message' => 'Product not found'
        ]);
    }

    if ($cartItem->quantity <= 0) {
        return response()->json([
            'success' => false,
            'message' => 'Quantity must be at least 1'
        ]);
    }

    if ($product->product_qty < $cartItem->quantity) {
        return response()->json([
            'success' => false,
            'message' => 'Not enough stock available'
        ]);
    }

    $product->product_qty -= $cartItem->quantity;

    $unavailableMessage = null;

    if ($product->product_qty <= 0) {
        $product->product_qty = 0;
        $product->is_available = 0;
        $unavailableMessage = '⚠️ Product is now unavailable';
    }

    $product->save();

    $cartItem->pick_up = 1;
    $cartItem->cancel = 0;
    $cartItem->save();

    $responseMessage = 'Pick-up successful';

    if ($unavailableMessage) {
        $responseMessage .= ' | ' . $unavailableMessage;
    }

    return response()->json([
        'success' => true,
        'message' => $responseMessage,
        'remaining_qty' => $product->product_qty,
        'is_available' => $product->is_available
    ]);
}

public function cancelPickUp_droid($id)
{
    try {
        $userID = Auth::id();

        $cartItem = Cart::with('product')
            ->where('id', $id)
            ->where('user_id', $userID)
            ->first();

        if (!$cartItem) {
            return response()->json([
                'success' => false,
                'message' => 'Cart item not found or unauthorized'
            ]);
        }

        $product = $cartItem->product;

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found'
            ]);
        }

        $product->product_qty += $cartItem->quantity;

        if ($product->product_qty > 0) {
            $product->is_available = 1;
        }

        $product->save();

        $cartItem->pick_up = 0;
        $cartItem->cancel = 1;
        $cartItem->prepared = 0;
        $cartItem->save();

        return response()->json([
            'success' => true,
            'message' => 'Pick-up canceled',
            'data' => [
                'product_qty' => $product->product_qty,
                'is_available' => $product->is_available,
                'pick_up' => $cartItem->pick_up,
                'cancel' => $cartItem->cancel,
                'prepared' => $cartItem->prepared
            ]
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Server error: ' . $e->getMessage()
        ], 500);
    }
}

}

