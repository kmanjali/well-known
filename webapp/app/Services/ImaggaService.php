<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class ImaggaService
{
    protected $apiKey;
    protected $apiSecret;

    public function __construct()
    {
        $this->apiKey = env('IMAGGA_API_KEY');
        $this->apiSecret = env('IMAGGA_API_SECRET');
    }

    public function getEmbeddingFromImage($imagePath)
    {
        // Generate local storage path correctly
        $localPath = storage_path('app/public/' . $imagePath);

        if (!file_exists($localPath)) {
            return null; // File not found
        }

        // Step 1: Upload image to Imagga
        $uploadResponse = Http::withBasicAuth($this->apiKey, $this->apiSecret)
            ->attach('image', file_get_contents($localPath), basename($imagePath))
            ->post('https://api.imagga.com/v2/uploads');

        if (!$uploadResponse->successful()) {
            return null;
        }

        $uploadData = $uploadResponse->json();
        $uploadId = $uploadData['result']['upload_id'] ?? null;

        if (!$uploadId) {
            return null;
        }

        // Step 2: Request visual search
        $searchResponse = Http::withBasicAuth($this->apiKey, $this->apiSecret)
            ->get("https://api.imagga.com/v2/visualsearch?upload_id={$uploadId}");

        if ($searchResponse->successful()) {
            $data = $searchResponse->json();
            return $data['result'] ?? null;
        }

        return null;
    }

}
