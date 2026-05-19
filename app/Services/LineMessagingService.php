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
        // Keep original for fallback or simple usage
        return $this->sendMessage($to, [
            [
                'type' => 'text',
                'text' => "Your ticket for {$eventTitle} is ready!"
            ],
            [
                'type' => 'image',
                'originalContentUrl' => $qrUrl,
                'previewImageUrl' => $qrUrl
            ]
        ]);
    }

    public function sendFlexTicket(string $to, string $viewUrl, $order)
    {
        $payload = [
            'type' => 'flex',
            'altText' => "Tickets for {$order->event->title}",
            'contents' => [
                'type' => 'bubble',
                'header' => [
                    'type' => 'box',
                    'layout' => 'vertical',
                    'contents' => [
                        [
                            'type' => 'text',
                            'text' => 'TICKETFLOW',
                            'weight' => 'bold',
                            'color' => '#ffffff',
                            'size' => 'xs',
                            'letterSpacing' => '0.2em'
                        ],
                        [
                            'type' => 'text',
                            'text' => $order->event->title,
                            'weight' => 'bold',
                            'color' => '#ffffff',
                            'size' => 'xl',
                            'margin' => 'md'
                        ]
                    ],
                    'backgroundColor' => $order->event->primary_color ?? '#2563eb'
                ],
                'body' => [
                    'type' => 'box',
                    'layout' => 'vertical',
                    'contents' => [
                        [
                            'type' => 'box',
                            'layout' => 'horizontal',
                            'contents' => [
                                [
                                    'type' => 'text',
                                    'text' => 'Customer',
                                    'size' => 'xs',
                                    'color' => '#aaaaaa'
                                ],
                                [
                                    'type' => 'text',
                                    'text' => $order->customer_name,
                                    'size' => 'xs',
                                    'color' => '#444444',
                                    'align' => 'end',
                                    'weight' => 'bold'
                                ]
                            ]
                        ],
                        [
                            'type' => 'box',
                            'layout' => 'horizontal',
                            'contents' => [
                                [
                                    'type' => 'text',
                                    'text' => 'Quantity',
                                    'size' => 'xs',
                                    'color' => '#aaaaaa'
                                ],
                                [
                                    'type' => 'text',
                                    'text' => $order->tickets->count() . ' Tickets',
                                    'size' => 'xs',
                                    'color' => '#444444',
                                    'align' => 'end',
                                    'weight' => 'bold'
                                ]
                            ],
                            'margin' => 'md'
                        ],
                        [
                            'type' => 'separator',
                            'margin' => 'lg'
                        ],
                        [
                            'type' => 'button',
                            'action' => [
                                'type' => 'uri',
                                'label' => 'VIEW TICKETS',
                                'uri' => $viewUrl
                            ],
                            'style' => 'primary',
                            'color' => '#000000',
                            'margin' => 'lg',
                            'height' => 'sm'
                        ]
                    ]
                ]
            ]
        ];

        return $this->sendMessage($to, [$payload]);
    }

    protected function sendMessage(string $to, array $messages)
    {
        if (!$this->channelAccessToken) {
            Log::error('LINE Channel Access Token not configured.');
            return;
        }

        $url = 'https://api.line.me/v2/bot/message/push';

        $response = Http::withToken($this->channelAccessToken)
            ->post($url, [
                'to' => $to,
                'messages' => $messages
            ]);

        if ($response->failed()) {
            Log::error('LINE Messaging API Error: ' . $response->body());
        }

        return $response->json();
    }
}
