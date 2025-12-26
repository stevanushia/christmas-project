<?php

namespace App\Http\Controllers;

use App\Models\Photo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class PhotoController extends Controller
{
    // 1. Show the Main Guest Page
    public function index() {
        return view('welcome');
    }

    // 2. The "Live" Feed
    public function feed() {
        $photos = Photo::latest()->take(50)->get();
        return view('partials.photo-grid', compact('photos'));
    }

    // 3. Handle Upload & AI Logic
    public function store(Request $request) {
        $request->validate([
            'photo' => 'required|image|max:10240' // 10MB max
        ]);

        // Save Image locally
        $path = $request->file('photo')->store('party_photos', 'public');

        // Call the AI Judge
        $aiResult = $this->analyzePhotoWithAI($path);

        // Save to Database
        Photo::create([
            'image_path' => $path,
            'caption' => $aiResult['caption'] ?? 'Festive vibes detected!',
            'verdict' => $aiResult['verdict'] ?? 'nice',
            'photographer_name' => 'Elf Cam',
        ]);

        return redirect()->back()->with('success', 'Evidence uploaded!');
    }

    // Private AI Function
    private function analyzePhotoWithAI($imagePath)
    {
        $apiKey = env('OPENAI_API_KEY');
        
        // Fix 1: Ensure we get the absolute path correctly
        $imagePathFull = storage_path('app/public/' . $imagePath);
        
        if (!file_exists($imagePathFull)) {
            Log::error("File missing: $imagePathFull");
            return ['verdict' => 'nice', 'caption' => 'Ghost photo! (File missing)'];
        }

        $imageData = base64_encode(file_get_contents($imagePathFull));
        $mimeType = mime_content_type($imagePathFull);

        $prompt = "You are a sarcastic, funny judge at a Christmas party. 
        Look at this photo and provide two things:
        1. A 'verdict' which must be exactly one of these words: 'naughty', 'nice', or 'chaos'.
        2. A 'caption' which is a short, witty, roast-style comment (max 15 words) about what is happening.
        
        Return ONLY a raw JSON object like this: {\"verdict\": \"naughty\", \"caption\": \"Text here\"}";

        try {
            /** @var \Illuminate\Http\Client\Response $response */
            $response = Http::withToken($apiKey)
                ->timeout(10) // Timeout after 10s so it doesn't hang forever
                ->post('https://api.openai.com/v1/chat/completions', [
                    'model' => 'gpt-4o', 
                    'messages' => [
                        [
                            'role' => 'user',
                            'content' => [
                                ['type' => 'text', 'text' => $prompt],
                                [
                                    'type' => 'image_url',
                                    'image_url' => [
                                        'url' => "data:$mimeType;base64,$imageData"
                                    ]
                                ]
                            ]
                        ]
                    ],
                    'max_tokens' => 100,
                    'response_format' => ['type' => 'json_object']
                ]);

            // --- FIX 2: Use body() instead of getBody() ---
            $rawBody = $response->body(); // ✅ works
            $data = $response->json();

            // Handle API Errors
            if (isset($data['error'])) {
                Log::error("OpenAI API Error: " . json_encode($data['error']));
                return ['verdict' => 'nice', 'caption' => 'The AI is on a coffee break! ☕'];
            }

            // Extract content
            $contentString = $data['choices'][0]['message']['content'] ?? null;
            
            if (!$contentString) {
                return ['verdict' => 'chaos', 'caption' => 'The AI is speechless.'];
            }

            return json_decode($contentString, true);

        } catch (\Exception $e) {
            Log::error("AI Error: " . $e->getMessage());
            return [
                'verdict' => 'nice', 
                'caption' => 'You look amazing! (AI failed)'
            ];
        }
    }

    public function create() {
        return view('upload');
    }
} 
// End of Class (Only ONE closing brace here)