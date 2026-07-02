<?php

namespace Tests\Feature\Dashboard;

use App\Services\BibleApiService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class BibleApiTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that BibleApiService can fetch bibles list with faked HTTP.
     */
    public function test_api_service_can_fetch_bibles_list(): void
    {
        Http::fake([
            'api.scripture.api.bible/v1/bibles' => Http::response([
                'data' => [
                    [
                        'id' => '59db411265ebfd97-01',
                        'name' => 'Reina-Valera 1960',
                        'language' => ['id' => 'spa', 'name' => 'Spanish'],
                    ],
                ],
            ], 200),
        ]);

        $service = new BibleApiService;
        $bibles = $service->getBibles();

        $this->assertCount(1, $bibles);
        $this->assertEquals('59db411265ebfd97-01', $bibles[0]['id']);
        $this->assertEquals('Reina-Valera 1960', $bibles[0]['name']);
    }

    /**
     * Test that BibleApiService can fetch books.
     */
    public function test_api_service_can_fetch_books(): void
    {
        Http::fake([
            'api.scripture.api.bible/v1/bibles/rv60/books' => Http::response([
                'data' => [
                    [
                        'id' => 'GEN',
                        'name' => 'Génesis',
                        'abbreviation' => 'Gn',
                    ],
                ],
            ], 200),
        ]);

        $service = new BibleApiService;
        $books = $service->getBooks('rv60');

        $this->assertCount(1, $books);
        $this->assertEquals('GEN', $books[0]['id']);
        $this->assertEquals('Génesis', $books[0]['name']);
    }

    /**
     * Test that BibleApiService can fetch chapters.
     */
    public function test_api_service_can_fetch_chapters(): void
    {
        Http::fake([
            'api.scripture.api.bible/v1/bibles/rv60/books/GEN/chapters' => Http::response([
                'data' => [
                    [
                        'id' => 'GEN.1',
                        'number' => '1',
                    ],
                ],
            ], 200),
        ]);

        $service = new BibleApiService;
        $chapters = $service->getChapters('rv60', 'GEN');

        $this->assertCount(1, $chapters);
        $this->assertEquals('GEN.1', $chapters[0]['id']);
        $this->assertEquals('1', $chapters[0]['number']);
    }

    /**
     * Test that BibleApiService can fetch verses.
     */
    public function test_api_service_can_fetch_verses(): void
    {
        Http::fake([
            'api.scripture.api.bible/v1/bibles/rv60/chapters/GEN.1/verses' => Http::response([
                'data' => [
                    [
                        'id' => 'GEN.1.1',
                        'number' => '1',
                    ],
                ],
            ], 200),
        ]);

        $service = new BibleApiService;
        $verses = $service->getVerses('rv60', 'GEN.1');

        $this->assertCount(1, $verses);
        $this->assertEquals('GEN.1.1', $verses[0]['id']);
        $this->assertEquals('1', $verses[0]['number']);
    }

    /**
     * Test that BibleApiService can fetch a single verse details.
     */
    public function test_api_service_can_fetch_single_verse(): void
    {
        Http::fake([
            'api.scripture.api.bible/v1/bibles/rv60/verses/GEN.1.1*' => Http::response([
                'data' => [
                    'id' => 'GEN.1.1',
                    'content' => 'En el principio creó Dios los cielos y la tierra.',
                    'reference' => 'Génesis 1:1',
                ],
            ], 200),
        ]);

        $service = new BibleApiService;
        $verse = $service->getVerse('rv60', 'GEN.1.1');

        $this->assertNotNull($verse);
        $this->assertEquals('GEN.1.1', $verse['id']);
        $this->assertEquals('En el principio creó Dios los cielos y la tierra.', $verse['content']);
    }
}
