<?php

namespace App\Services;

class RajaOngkirService
{
    protected $apiKey;
    protected $baseUrl;
    protected $client;

    public function __construct()
    {
        $this->apiKey = env('RAJAONGKIR_API_KEY');
        $this->baseUrl = env('RAJAONGKIR_BASE_URL');
        $this->client = \Config\Services::curlrequest([
            'base_URI' => $this->baseUrl,
            'headers' => [
                'key' => $this->apiKey,
                'Accept' => 'application/json'
            ],
            'http_errors' => false
        ]);
    }

    /**
     * Search domestic destinations
     */
    public function getDestination(string $keyword): array
    {
        if (empty($keyword)) {
            return [];
        }

        $response = $this->client->get('destination/domestic-destination', [
            'query' => [
                'search' => $keyword
            ]
        ]);

        $body = json_decode($response->getBody(), true);
        if (isset($body['meta']['code']) && $body['meta']['code'] == 200) {
            return $body['data'] ?? [];
        }

        return [];
    }

    /**
     * Calculate domestic shipping cost
     */
    public function getCost(string $origin, string $destination, int $weight, string $courier): array
    {
        $response = $this->client->post('calculate/domestic-cost', [
            'form_params' => [
                'origin'      => $origin,
                'destination' => $destination,
                'weight'      => $weight,
                'courier'     => $courier
            ]
        ]);

        $body = json_decode($response->getBody(), true);
        if (isset($body['meta']['code']) && $body['meta']['code'] == 200) {
            return $body['data'] ?? [];
        }

        return [];
    }
}
