<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsappService
{
    public static function sendMessage(string $to, string $message): array
    {
        // Retrieve configuration from .env or config file
        $url = config('services.whatsapp.api_url');
        $clientId = config('services.whatsapp.client_id');
        $token = config('services.whatsapp.token');

        // Validate essential configuration
        if (!$url || !$clientId || !$token) {
            throw new \Exception('Missing WhatsApp service configuration');
        }

        // Prepare the request payload and headers
        $body = [
            'client_id' => $clientId,
            'mobile' => $to,
            'text' => $message,
        ];

        try {
            // Make the HTTP request using Laravel's HTTP client
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $token,
                'Content-Type' => 'application/json',
            ])->post($url, $body);

            // Check the HTTP response status
            if ($response->failed()) {
                throw new \Exception("WhatsApp API error: " . $response->body());
            }
            // Parse the JSON response
            return $response->json();

        } catch (\Exception $e) {
            // Log the error message
            Log::error('Error sending WhatsApp message', [
                'error' => $e->getMessage(),
                'payload' => $body,
            ]);
            // Rethrow the exception for further handling
            throw $e;
        }
    }
}
