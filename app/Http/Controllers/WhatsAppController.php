<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class WhatsAppController extends Controller
{
    /**
     * Receive message from WhatsApp webhook
     */
    public function receive(Request $request)
    {
        // dd($request->all()); // For testing: dump the incoming request
        $message = $request->input('messages.0.text.body');
        $from = $request->input('messages.0.from');

        if (!$message) {
            return response('No message', 200);
        }

        // STEP 1: If user says YES → Confirm Order
        if (strtolower(trim($message)) === "yes") {
            return $this->confirmOrder($from);
        }

        // STEP 2: Extract items using AI
        $items = $this->extractItemsWithAI($message);
        if (!$items) {
            return $this->sendWhatsApp($from, "Sorry, I couldn't understand the items. Please type again.");
        }

        // STEP 3: Match products in DB
        $matched = $this->matchProducts($items);
        if (empty($matched)) {
            return $this->sendWhatsApp($from, "Sorry, no items found in stock matching your request.");
        }

        // Save temporarily in cache for 10 minutes
        Cache::put("order_$from", $matched, now()->addMinutes(10));

        // Prepare reply
        $reply = "Here are the available items:\n\n";
        $index = 1;
        foreach ($matched as $m) {
            $reply .= "$index. {$m['name']} ({$m['unit']}) – {$m['price']} QAR\n";
            $index++;
        }
        $reply .= "\nReply YES to place your order.";

        return $this->sendWhatsApp($from, $reply);
    }

    /**
     * Extract grocery items from user message using AI
     */
    private function extractItemsWithAI($message)
    {
        // DEMO MODE - Returns mock items based on keywords (no API key needed)
        if (env('AI_PROVIDER') === 'groq') {
            return $this->extractWithDemo($message);
        }

        $prompt = "User message: \"$message\"

Extract only grocery/food items from this message in JSON array format.
Each item should have 'name' and 'qty' fields.
Example format:
[
  {\"name\": \"milk\", \"qty\": 1},
  {\"name\": \"bread\", \"qty\": 1}
]

Only return the JSON array, no explanations.";

        try {
            // Using Groq API (cheaper and faster) - set API_PROVIDER=groq in .env
            // Or use OpenAI - set API_PROVIDER=openai in .env
            
            if (env('AI_PROVIDER') === 'groq') {
                return $this->extractWithGroq($prompt);
            }elseif(env('AI_PROVIDER') === 'gemini'){
                return $this->extractWithGemini($prompt);
            }else {
                return $this->extractWithOpenAI($prompt);
            }
        } catch (\Exception $e) {
            Log::error('AI extraction error: ' . $e->getMessage());
            return null;
        }
    }

// private function extractItemsWithAI($message)
// {
//     $prompt = "User message: \"$message\"

// Extract only grocery/food items from this message in JSON array format.
// Each item should have:
// - name
// - qty

// Example output:
// [
//   {\"name\": \"milk\", \"qty\": 1},
//   {\"name\": \"bread\", \"qty\": 1}
// ]

// Return ONLY the JSON array.";

//     try {
//         switch (env('AI_PROVIDER')) {

//             case 'gemini':
//                 return $this->extractWithGemini($prompt);

//             case 'groq':
//                 return $this->extractWithGroq($prompt);

//             case 'openai':
//                 return $this->extractWithOpenAI($prompt);

//             case 'demo':
//             default:
//                 return $this->extractWithDemo($message);
//         }

//     } catch (\Exception $e) {
//         Log::error('AI extraction error: ' . $e->getMessage());
//         return null;
//     }
// }


    /**
     * Extract items using DEMO MODE (no API key needed)
     * Simulates AI by matching keywords in user message
     */
    private function extractWithDemo($message)
    {
        $message = strtolower($message);
        $items = [];

        // Define keyword mappings
        $keywords = [
            'milk' => ['milk', 'laban', 'dairy', 'almarai'],
            'bread' => ['bread', 'bazzar', 'bakery'],
            'flour' => ['flour', 'powder', 'wheat'],
            'eggs' => ['eggs', 'baladna', 'poultry'],
            'ice cream' => ['ice cream', 'dandy', 'frozen'],
            'chips' => ['chips', 'snacks', 'lays'],
            'pepsi' => ['pepsi', 'cola', 'coke', 'beverages'],
            'spice' => ['spice', 'mix', 'seasoning'],
            'rice' => ['rice', 'basmati', 'india gate'],
        ];

        foreach ($keywords as $itemName => $searchTerms) {
            foreach ($searchTerms as $term) {
                if (strpos($message, $term) !== false) {
                    $items[] = ['name' => $itemName, 'qty' => 1];
                    break;
                }
            }
        }

        return empty($items) ? null : $items;
    }

    /**
     * Extract items using OpenAI
     */
    private function extractWithOpenAI($prompt)
    {
        $response = Http::withToken(env('OPENAI_API_KEY'))
            ->post("https://api.openai.com/v1/chat/completions", [
                "model" => "gpt-3.5-turbo",
                "messages" => [
                    ["role" => "user", "content" => $prompt]
                ],
                "temperature" => 0.3,
            ]);

        $text = $response->json()['choices'][0]['message']['content'] ?? null;
        
        return json_decode($text, true);
    }

    /**
     * Extract items using Groq (cheaper alternative)
     */
    private function extractWithGroq($prompt)
    {
        $response = Http::withToken(env('GROQ_API_KEY'))
            ->post("https://api.groq.com/openai/v1/chat/completions", [
                "model" => "mixtral-8x7b-32768",
                "messages" => [
                    ["role" => "user", "content" => $prompt]
                ],
                "temperature" => 0.3,
            ]);

        $text = $response->json()['choices'][0]['message']['content'] ?? null;
        
        return json_decode($text, true);
    }

    /**
     * Match extracted items with products in database
     */
    private function matchProducts($items)
    {
        $matched = [];

        if (!is_array($items)) {
            return $matched;
        }

        foreach ($items as $item) {
            $searchTerm = $item['name'] ?? '';
            
            // Search by name or keywords
            $product = Product::where('name', 'LIKE', '%' . $searchTerm . '%')
                ->orWhere('keywords', 'LIKE', '%' . $searchTerm . '%')
                ->first();

            if ($product) {
                $matched[] = [
                    'product_id' => $product->id,
                    'name' => $product->name,
                    'category' => $product->category,
                    'unit' => $product->unit,
                    'price' => $product->price,
                    'image_url' => $product->image_url,
                    'qty' => $item['qty'] ?? 1,
                ];
            }
        }

        return $matched;
    }

    /**
     * Confirm order when user replies YES
     */
    private function confirmOrder($from)
    {
        $items = Cache::get("order_$from");

        if (!$items) {
            return $this->sendWhatsApp($from, "❌ No active order found. Please start by typing what you need.");
        }

        $total = 0;
        foreach ($items as $item) {
            $total += $item['price'] * ($item['qty'] ?? 1);
        }

        $order = Order::create([
            'whatsapp_user' => $from,
            'items' => $items,
            'total' => $total,
            'status' => 'pending',
        ]);

        // Clear cache
        Cache::forget("order_$from");

        $reply = "✅ Order Placed Successfully!\n\n";
        $reply .= "Order #" . $order->id . "\n";
        $reply .= "Total: " . number_format($total, 2) . " QAR\n\n";
        $reply .= "Thank you for your order! Your groceries will be delivered soon.";

        return $this->sendWhatsApp($from, $reply);
    }

    /**
     * Send message back to WhatsApp user
     * Currently returns JSON for testing via Postman
     */
    private function sendWhatsApp($to, $text)
    {
        // Store message in cache for testing
        Cache::put("whatsapp_reply_$to", $text, now()->addMinutes(30));

        // In production, uncomment to send actual WhatsApp message:
        /*
        Http::withToken(env('WHATSAPP_TOKEN'))
            ->post("https://graph.facebook.com/v18.0/" . env('WHATSAPP_PHONE_ID') . "/messages", [
                "messaging_product" => "whatsapp",
                "to" => $to,
                "type" => "text",
                "text" => [
                    "body" => $text
                ]
            ]);
        */

        return response()->json([
            'success' => true,
            'message' => 'Message processed',
            'reply' => $text,
            'user' => $to
        ], 200);
    }

    /**
     * Test endpoint to get last reply (for Postman testing)
     */
    public function getLastReply($whatsapp_user)
    {
        $reply = Cache::get("whatsapp_reply_$whatsapp_user");

        if (!$reply) {
            return response()->json([
                'message' => 'No reply found',
            ], 404);
        }

        return response()->json([
            'user' => $whatsapp_user,
            'reply' => $reply
        ], 200);
    }
    private function extractWithGemini($prompt)
    {
        try {

            $response = Http::post(
                "https://generativelanguage.googleapis.com/v1/models/gemini-pro:generateContent?key=" . env('GEMINI_API_KEY'),
                [
                    "contents" => [
                        [
                            "parts" => [
                                ["text" => $prompt]
                            ]
                        ]
                    ]
                ]
            );

            // Extract text safely
            $text = $response->json()['candidates'][0]['content']['parts'][0]['text'] ?? null;

            if (!$text) {
                Log::error("Gemini returned no text: " . json_encode($response->json()));
                return null;
            }

            // Clean possible ```json ... ``` blocks
            $text = preg_replace('/```json|```/i', '', $text);
            $text = trim($text);

            // Decode JSON
            $decoded = json_decode($text, true);

            if (!is_array($decoded)) {
                Log::error("Gemini JSON decoding failed: " . $text);
                return null;
            }

            return $decoded;

        } catch (\Exception $e) {
            Log::error('Gemini Error: ' . $e->getMessage());
            return null;
        }
    }


}
