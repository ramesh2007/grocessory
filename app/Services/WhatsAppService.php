<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    private $apiToken;
    private $vendorUid;
    private $apiBaseUrl;

    public function __construct()
    {
        $this->apiToken = 'vSIrJUvlhdCzkLtx9HIe3rVPjcWcQ0DRRLYPr6IyoCI8U6Z9LN8CBrpbP8JKEFjZ';
        $this->vendorUid = '4874d34d-a9c9-4dea-96d3-85604a3b63e8';
        $this->apiBaseUrl = 'https://whatsapp-cloud.rakonex.com/api';
    }

    public function sendMessage($to, $text)
    {
        try {
            $endpoint = $this->apiBaseUrl . '/' . $this->vendorUid . '/contact/send-message';

            $response = Http::post($endpoint, [
                'token' => $this->apiToken,
                'phone_number' => $to, // Updated field name
                'message_body' => $text // Updated field name
            ]);

            if ($response->successful()) {
                return [
                    'success' => true,
                    'message' => 'Message sent successfully',
                    'response' => $response->json()
                ];
            } else {
                Log::error('WhatsApp API Error: ' . $response->body());
                return [
                    'success' => false,
                    'message' => 'Failed to send message',
                    'error' => $response->body()
                ];
            }
        } catch (\Exception $e) {
            Log::error('WhatsApp API Exception: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'An error occurred while sending the message',
                'error' => $e->getMessage()
            ];
        }
    }
}