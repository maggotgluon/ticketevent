<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class LineMessagingService
{
    protected $channelAccessToken;

    public function __construct()
    {
        $this->channelAccessToken = config('services.line.channel_token');
    }

    public function sendTicket(string $to, string $qrUrl, string $eventTitle)
    {
        if (!$this->channelAccessToken) {
            Log::error('LINE Channel Access Token not configured.');
            return;
        }

        $url = 'https://api.line.me/v2/bot/message/push';

        $payload = [
            'to' => $to,
            'messages' => [
                [
                    'type' => 'text',
                    'text' => "Your ticket for {$eventTitle} is ready!"
                ],
                [
                    'type' => 'image',
                    'originalContentUrl' => $qrUrl,
                    'previewImageUrl' => $qrUrl
                ]
            ]
        ];

        $response = Http::withToken($this->channelAccessToken)
            ->post($url, $payload);

        if ($response->failed()) {
            Log::error('LINE Messaging API Error: ' . $response->body());
        }

        return $response->json();
    }
}
