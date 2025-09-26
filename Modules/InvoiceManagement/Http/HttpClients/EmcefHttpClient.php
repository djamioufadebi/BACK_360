<?php

namespace Modules\InvoiceManagement\Http\HttpClients;

use Illuminate\Support\Facades\Http;
use App\Exceptions\NormalizationException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Log;

class EmcefHttpClient
{
    private const EMCEF_API_TOKEN = 'EMCEF_API_TOKEN';
    private const EMCEF_INVOICE_API_URL = 'EMCEF_INVOICE_API_URL';

    public function post(string $url, array $data): array
    {
        $response = Http::withToken(env(self::EMCEF_API_TOKEN))
                        ->post(env(self::EMCEF_INVOICE_API_URL) . $url, $data);
        
        $this->handleResponse($response);

        return $response->json();
    }

    public function put(string $url, array $data): array
    {
        $response = Http::withToken(env(self::EMCEF_API_TOKEN))
                        ->put(env(self::EMCEF_INVOICE_API_URL) . $url, $data);
        
        $this->handleResponse($response);
        
        return $response->json();
    }
    
    private function handleResponse(Response $response): void
    {
        if (!$response->successful()) {
            Log::error("EMCEF API ERROR: " . $response->body());
            throw new NormalizationException('Impossible de contacter le service de normalisation en ce moment.');
        }

        $jsonResponse = $response->json();
        if (isset($jsonResponse["errorCode"])) {
            Log::error("EMCEF API ERROR: " . $jsonResponse["errorDesc"]);
            throw new NormalizationException($jsonResponse["errorDesc"]);
        }
    }
}