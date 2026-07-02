<?php

namespace Tests\Unit;

use App\Services\YoutubeService;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class YoutubeServiceTest extends TestCase
{
    /**
     * Test mock videos list structure.
     */
    public function test_get_mock_videos_returns_expected_structure(): void
    {
        $service = new YoutubeService;
        $videos = $service->getMockVideos();

        $this->assertIsArray($videos);
        $this->assertCount(3, $videos);
        $this->assertEquals('dQw4w9WgXcQ', $videos[0]['video_id']);
        $this->assertEquals('Caminando con Fe en la Tormenta', $videos[0]['title']);
        $this->assertNotEmpty($videos[0]['thumbnail']);
    }

    /**
     * Test getRecentVideos falls back to mock list when keys are empty.
     */
    public function test_get_recent_videos_falls_back_when_credentials_empty(): void
    {
        // Force empty API Key and Channel ID in config/env
        config(['services.youtube.key' => '']);
        config(['services.youtube.channel' => '']);

        $service = new YoutubeService;
        $videos = $service->getRecentVideos();

        $this->assertIsArray($videos);
        $this->assertCount(3, $videos);
        $this->assertEquals('dQw4w9WgXcQ', $videos[0]['video_id']);
    }

    /**
     * Test getRecentVideos parses a valid successful YouTube response correctly.
     */
    public function test_get_recent_videos_parses_api_response_correctly(): void
    {
        Http::fake([
            'https://www.googleapis.com/youtube/v3/search*' => Http::response([
                'items' => [
                    [
                        'id' => ['videoId' => 'xyz123abc99'],
                        'snippet' => [
                            'title' => 'Sermón de la Gracia',
                            'description' => 'Un sermón profundo sobre la gracia.',
                            'publishedAt' => '2026-07-01T15:00:00Z',
                            'thumbnails' => [
                                'high' => ['url' => 'https://example.com/thumb.jpg'],
                            ],
                        ],
                    ],
                ],
            ], 200),
        ]);

        // Instantiate with dummy credentials to bypass the empty check
        $service = $this->getMockBuilder(YoutubeService::class)
            ->onlyMethods([])
            ->disableOriginalConstructor()
            ->getMock();

        // Use reflection or just set properties
        $reflector = new \ReflectionClass(YoutubeService::class);

        $apiKeyProp = $reflector->getProperty('apiKey');
        $apiKeyProp->setAccessible(true);
        $apiKeyProp->setValue($service, 'fake-api-key');

        $channelIdProp = $reflector->getProperty('channelId');
        $channelIdProp->setAccessible(true);
        $channelIdProp->setValue($service, 'fake-channel-id');

        $videos = $service->getRecentVideos();

        $this->assertCount(1, $videos);
        $this->assertEquals('xyz123abc99', $videos[0]['video_id']);
        $this->assertEquals('Sermón de la Gracia', $videos[0]['title']);
        $this->assertEquals('https://example.com/thumb.jpg', $videos[0]['thumbnail']);
    }
}
