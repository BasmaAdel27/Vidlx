<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsappService
{
    public static function sendMessage(string $to, string $message): array
    {
        $url = config('services.whatsapp.api_url');

        $setting_clientId = Setting::where('key', 'WHATSAPP_CLIENT_ID')->first();
        $setting_token = Setting::where('key', 'WHATSAPP_TOKEN')->first();

       // Check for empty or null values and fallback to defaults
        $clientId = !empty($setting_clientId?->value) ? $setting_clientId->value : config('services.whatsapp.client_id');
        $token = !empty($setting_token?->value) ? $setting_token->value : config('services.whatsapp.token');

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
