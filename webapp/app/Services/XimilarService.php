<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class XimilarService
{
    protected $apiKey;

    public function __construct()
    {
        $this->apiKey = env('XIMILAR_API_KEY'); // put your key in .env
    }

    public function getEmbeddingFromImage($imagePath)
    {
        $imageUrl = asset('storage/' . $imagePath);

        $response = Http::withHeaders([
            'Authorization' => 'Token ' . $this->apiKey,
            'Content-Type' => 'application/json',
        ])->post('https://api.ximilar.com/recognition/v2/detect/general', [
            'records' => [
                ['_url' => $imageUrl]
            ]
        ]);

        if ($response->successful()) {
            $data = $response->json();

            // Ximilar returns features/objects → you may need to extract embeddings differently
            // Example: return first embedding vector if available
            return $data['records'][0]['_embedding'] ?? null;
        }

        return null;
    }
}
