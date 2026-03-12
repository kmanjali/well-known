<?php
namespace App\Services;

use GuzzleHttp\Client;

class ClarifaiService
{
    protected $apiKey;
    protected $userId;
    protected $appId;
    protected $client;

    public function __construct()
    {
        $this->apiKey = env('CLARIFAI_API_KEY');
        $this->userId = env('CLARIFAI_USER_ID'); // e.g., omahdavi
        $this->appId  = env('CLARIFAI_APP_ID');  // e.g., HandbagSearchApp

        $this->client = new Client([
            'base_uri' => 'https://api.clarifai.com/v2/',
            'headers'  => [
                'Authorization' => 'Key ' . $this->apiKey,
                'Content-Type'  => 'application/json'
            ]
        ]);
    }

    public function addInput($imageUrl, $metadata = [])
    {
        $response = $this->client->post("users/{$this->userId}/apps/{$this->appId}/inputs", [
            'json' => [
                'inputs' => [
                    [
                        'data' => [
                            'image' => ['url' => $imageUrl],
                            'metadata' => $metadata
                        ]
                    ]
                ]
            ]
        ]);

        return json_decode($response->getBody(), true);
    }

    public function searchByImage($imageUrl)
    {
        $response = $this->client->post("users/{$this->userId}/apps/{$this->appId}/inputs/searches", [
            'json' => [
                'query' => [
                    'ands' => [
                        [
                            'input' => [
                                'data' => [
                                    'image' => ['url' => $imageUrl]
                                ]
                            ]
                        ]
                    ]
                ],
                'per_page' => 24
            ]
        ]);
        return json_decode($response->getBody(), true);
    }


    public function getInput($inputId)
    {
        $response = $this->client->get("users/{$this->userId}/apps/{$this->appId}/inputs/{$inputId}");
        return json_decode($response->getBody(), true);
    }

}
