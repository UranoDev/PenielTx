<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class YoutubeService
{
    protected string $apiKey;

    protected string $channelId;

    protected string $baseUrl = 'https://www.googleapis.com/youtube/v3';

    public function __construct()
    {
        $this->apiKey = env('YOUTUBE_API_KEY') ?: '';
        $this->channelId = env('YOUTUBE_CHANNEL_ID') ?: '';

        if (Schema::hasTable('settings')) {
            if (empty($this->apiKey)) {
                $this->apiKey = setting('youtube_api_key', '');
            }
            if (empty($this->channelId)) {
                $this->channelId = setting('youtube_channel_id', 'UC_x5XG1OV2P6u_G7yMDFzXQ');
            }
        }
    }

    /**
     * Get recent videos from the channel using YouTube Data API.
     * Falls back to mock data if API fails or credentials are empty.
     *
     * @return array<int, array{video_id: string, title: string, description: string, published_at: string, thumbnail: string}>
     */
    public function getRecentVideos(int $maxResults = 10): array
    {
        if (empty($this->apiKey) || empty($this->channelId)) {
            Log::info('YouTube API key or Channel ID is missing. Returning mock videos.');

            return $this->getMockVideos();
        }

        try {
            $response = Http::get("{$this->baseUrl}/search", [
                'key' => $this->apiKey,
                'channelId' => $this->channelId,
                'part' => 'snippet',
                'order' => 'date',
                'maxResults' => $maxResults,
                'type' => 'video',
            ]);

            if ($response->successful()) {
                $items = $response->json('items') ?? [];
                $videos = [];

                foreach ($items as $item) {
                    $videoId = data_get($item, 'id.videoId');
                    if ($videoId) {
                        $videos[] = [
                            'video_id' => $videoId,
                            'title' => data_get($item, 'snippet.title'),
                            'description' => data_get($item, 'snippet.description'),
                            'published_at' => data_get($item, 'snippet.publishedAt'),
                            'thumbnail' => data_get($item, 'snippet.thumbnails.high.url')
                                ?? data_get($item, 'snippet.thumbnails.medium.url')
                                ?? data_get($item, 'snippet.thumbnails.default.url'),
                        ];
                    }
                }

                return $videos;
            }

            Log::warning('YouTube API request failed: '.$response->body());
        } catch (\Exception $e) {
            Log::error('YouTube API Exception: '.$e->getMessage());
        }

        return $this->getMockVideos();
    }

    /**
     * Returns robust mock video list for fallback and offline dev/testing.
     */
    public function getMockVideos(): array
    {
        return [
            [
                'video_id' => 'dQw4w9WgXcQ',
                'title' => 'Caminando con Fe en la Tormenta',
                'description' => 'Serie: Vida Abundante · Parte 4. Predicado por el Pr. Esteban Martínez el 21 de Junio de 2026.',
                'published_at' => '2026-06-21T12:00:00Z',
                'thumbnail' => 'https://images.unsplash.com/photo-1518005020951-eccb494ad742?q=80&w=600&auto=format&fit=crop',
            ],
            [
                'video_id' => '78_8g21V_H8',
                'title' => 'El Valor Supremo de la Gracia',
                'description' => 'Serie: Doctrinas. Predicado por el Pr. Esteban Martínez el 14 de Junio de 2026.',
                'published_at' => '2026-06-14T12:00:00Z',
                'thumbnail' => 'https://images.unsplash.com/photo-1461360370896-922624d12aa1?q=80&w=600&auto=format&fit=crop',
            ],
            [
                'video_id' => 'm4jDszF9nfc',
                'title' => 'Crianza con Principios Eternos',
                'description' => 'Serie: Familia. Predicado por el Pr. Carlos Ortega el 7 de Junio de 2026.',
                'published_at' => '2026-06-07T12:00:00Z',
                'thumbnail' => 'https://images.unsplash.com/photo-1515003197210-e0cd71810b5f?q=80&w=600&auto=format&fit=crop',
            ],
        ];
    }
}
