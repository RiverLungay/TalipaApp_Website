<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class OpenAIController extends Controller
{
    
public function describeUploadedImage(Request $request)
{
    if (!$request->hasFile('image')) {
        return response()->json(['error' => 'No image uploaded'], 400);
    }

    // Convert image to base64
    $imageData = base64_encode(file_get_contents($request->file('image')->getRealPath()));

    $response = Http::withHeaders([
    'Authorization' => 'Bearer ' . env('OPENAI_API_KEY'),
    'Content-Type'  => 'application/json',
])->post('https://api.openai.com/v1/chat/completions', [
    'model' => 'gpt-4o-mini',
    'messages' => [
        [
            'role' => 'system',
            'content' => 'You are a food image classifier. Respond with ONLY the name of the dish. No explanations, no articles (no "the"), no extra words. Return a single word or short dish name only.'
        ],
        [
            'role' => 'user',
            'content' => [
                ['type' => 'text', 'text' => 'Identify the dish in this image. Respond with only the dish name.'],
                ['type' => 'image_url', 'image_url' => ['url' => 'data:image/png;base64,' . $imageData]],
            ],
        ],
    ],
]);

    $data = $response->json();
    $answer = $data['choices'][0]['message']['content'] ?? 'Unknown';

$dish = strtolower(trim($answer));

return response()->json([
    'object' => $dish
]);
}

public function describeDish(Request $request)
{
    $dish = $request->input('dish');
    $language = $request->input('language', 'english');
    $numPeople = intval($request->input('numPeople', 1));

    if (!$dish) {
        return response()->json(['error' => 'No dish provided'], 400);
    }

    $blockedKeywords = [
        'drug', 'cocaine', 'meth', 'heroin', 'weed', 'marijuana',
        'alcohol', 'beer', 'wine', 'vodka',
        'poison', 'toxic', 'chemical', 'explosive'
    ];

    foreach ($blockedKeywords as $word) {
        if (stripos($dish, $word) !== false) {
            return response()->json(['error' => 'Invalid input. Please enter a valid food dish.'], 400);
        }
    }

    $languageInstruction = match (strtolower($language)) {
        'filipino' => 'Respond in Filipino (Tagalog).',
        default => 'Respond in English.',
    };

    $response = Http::withHeaders([
        'Authorization' => 'Bearer ' . env('OPENAI_API_KEY'),
        'Content-Type'  => 'application/json',
    ])->post('https://api.openai.com/v1/chat/completions', [
        'model' => 'gpt-4o-mini',
        'messages' => [
            [
                'role' => 'system',
                'content' => "
You are a strict food assistant.

Rules:
- Only respond to real food dishes.
- Do NOT respond to drugs, alcohol, illegal substances, or harmful/toxic items.
- Always return JSON only.
{$languageInstruction}
"
            ],
            [
                'role' => 'user',
                'content' => "
Provide JSON with:
- ingredients: array of ingredient names **without quantities**
- recipe: step-by-step instructions with quantities scaled for {$numPeople} people.

Format:
{
  \"dish\": \"Dish Name\",
  \"ingredients\": [\"Ingredient1\", \"Ingredient2\"],
  \"recipe\": \"Step-by-step instructions with quantities\"
}

Dish: {$dish}"
            ],
        ],
    ]);

    $data = $response->json();
    $answer = $data['choices'][0]['message']['content'] ?? '{}';
    $parsed = json_decode($answer, true);

    if (!is_array($parsed)) {
        if (preg_match('/\{.*\}/s', $answer, $match)) {
            $parsed = json_decode($match[0], true);
        }
    }

    return response()->json($parsed ?: ['dish' => $dish, 'ingredients' => [], 'recipe' => '']);
}









public function describeDishImage(Request $request)
{
    if (!$request->hasFile('image')) {
        return response()->json(['error' => 'No image uploaded'], 400);
    }

    // Convert uploaded image to base64
    $imageData = base64_encode(file_get_contents($request->file('image')->getRealPath()));
    $language = $request->input('language', 'english');


    $response = Http::withHeaders([
        'Authorization' => 'Bearer ' . env('OPENAI_API_KEY'),
        'Content-Type' => 'application/json',
    ])->post('https://api.openai.com/v1/chat/completions', [
        'model' => 'gpt-4o-mini',
        'messages' => [
            [
    'role' => 'system',
    'content' => "You are a culinary expert and food image recognizer.

You MUST respond strictly in {$language}.

- If language is Filipino, use Filipino words (Tagalog).
- Do not respond in English unless the language is English.

Always return JSON only:
{
  \"dish\": \"Dish name in {$language}\",
  \"ingredients\": [\"ingredient1\",\"ingredient2\"]
}

No explanation."
],

            [
                'role' => 'user',
                'content' => [
                    [
                        'type' => 'text',
                        'text' => "Identify the food in this image. Respond in JSON only with keys:\n" .
                                 "{\"dish\":\"Name of the dish\", \"ingredients\":[\"ingredient1\",\"ingredient2\",...]}. " .
                                 "Return only ingredient names (no quantities, no units, no extra text)."
                    ],
                    [
                        'type' => 'image_url',
                        'image_url' => ['url' => 'data:image/png;base64,' . $imageData]
                    ],
                ],
            ],
        ],
    ]);

    $data = $response->json();
    $answer = $data['choices'][0]['message']['content'] ?? '{}';

    // Attempt to decode JSON
    $parsed = json_decode($answer, true);

    // Fallback: extract JSON from text if needed
    if (!is_array($parsed)) {
        if (preg_match('/\{.*\}/s', $answer, $match)) {
            $parsed = json_decode($match[0], true);
        }
    }

    // Final fallback
    if (!is_array($parsed)) {
        $parsed = ['dish' => 'Unknown', 'ingredients' => []];
    }

    // Clean ingredients: remove empty, trim, lowercase, remove duplicates
    if (isset($parsed['ingredients']) && is_array($parsed['ingredients'])) {
        $parsed['ingredients'] = array_values(array_unique(array_filter(array_map('trim', $parsed['ingredients']))));
    } else {
        $parsed['ingredients'] = [];
    }

    // Ensure dish key exists
    if (!isset($parsed['dish']) || empty($parsed['dish'])) {
        $parsed['dish'] = 'Unknown';
    }

    return response()->json($parsed);
}




public function describeUploadedAudio(Request $request)
{
    if (!$request->hasFile('audio')) {
        return response()->json(['error' => 'No audio uploaded'], 400);
    }

    $audioPath = $request->file('audio')->getRealPath();

    // Step 1: Transcribe audio using Whisper
    $transcription = Http::withHeaders([
        'Authorization' => 'Bearer ' . env('OPENAI_API_KEY'),
    ])->attach(
        'file', file_get_contents($audioPath), $request->file('audio')->getClientOriginalName()
    )->post('https://api.openai.com/v1/audio/transcriptions', [
        'model' => 'whisper-1',
    ]);

    if (!$transcription->successful()) {
        return response()->json(['error' => 'Transcription failed', 'details' => $transcription->json()], 500);
    }

    $recognizedText = $transcription->json()['text'];

    // Step 2: Send transcription to GPT just to get the item name
    $response = Http::withHeaders([
        'Authorization' => 'Bearer ' . env('OPENAI_API_KEY'),
        'Content-Type'  => 'application/json',
    ])->post('https://api.openai.com/v1/chat/completions', [
        'model' => 'gpt-4o-mini',
        'messages' => [
            [
                'role' => 'system',
                'content' => 'You are a chef assistant. Respond ONLY in JSON with the key "dish". "dish" is the name of the dish mentioned in the text.',
            ],
            [
                'role' => 'user',
                'content' => "Recognized speech: \"$recognizedText\". Extract only the dish name.",
            ],
        ],
    ]);

    return response()->json($response->json());
}


public function describeAudioIngredients(Request $request)
{
    if (!$request->hasFile('audio')) {
        return response()->json(['error' => 'No audio uploaded'], 400);
    }
    $language = $request->input('language', 'english');
    $audioPath = $request->file('audio')->getRealPath();
    

    // Step 1: Transcribe audio using Whisper
    $transcription = Http::withHeaders([
        'Authorization' => 'Bearer ' . env('OPENAI_API_KEY'),
    ])->attach(
        'file', file_get_contents($audioPath), $request->file('audio')->getClientOriginalName()
    )->post('https://api.openai.com/v1/audio/transcriptions', [
        'model' => 'whisper-1',
    ]);

    if (!$transcription->successful()) {
        return response()->json(['error' => 'Transcription failed', 'details' => $transcription->json()], 500);
    }

    $recognizedText = $transcription->json()['text'];

    $response = Http::withHeaders([
    'Authorization' => 'Bearer ' . env('OPENAI_API_KEY'),
    'Content-Type'  => 'application/json',
])->post('https://api.openai.com/v1/chat/completions', [
    'model' => 'gpt-4o-mini',
    'messages' => [
        [
            'role' => 'system',
            'content' => "You are a chef assistant.

Respond ONLY in {$language}.

Return STRICT JSON only:
{
  \"dish\": \"string\",
  \"ingredients\": [\"string\"]
}"
        ],
        [
            'role' => 'user',
            'content' => "Recognized speech: \"$recognizedText\". Extract dish and ingredients.",
        ],
    ],
]);

$data = $response->json();

$content = $data['choices'][0]['message']['content'] ?? '{}';

// ✅ Clean possible markdown code block
$content = trim($content);
$content = preg_replace('/^```json|```$/m', '', $content);

// ✅ Decode safely
$parsed = json_decode($content, true);

if (!is_array($parsed)) {
    return response()->json([
        'error' => 'Invalid AI JSON response',
        'raw' => $content
    ], 500);
}

return response()->json($parsed);
}





}
