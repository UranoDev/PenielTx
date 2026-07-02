<?php

namespace Tests\Feature;

use App\Models\BibleBook;
use App\Models\BibleVerse;
use App\Models\BibleVersion;
use App\Models\Creed;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicCreedsTest extends TestCase
{
    use RefreshDatabase;

    protected Creed $activeCreed;

    protected Creed $inactiveCreed;

    protected function setUp(): void
    {
        parent::setUp();

        // 1. Setup mock bible data
        $version = BibleVersion::create([
            'code' => 'rv60',
            'name' => 'Reina-Valera 1960',
        ]);

        $book = BibleBook::create([
            'code' => 'JHN',
            'name' => 'Juan',
            'abbreviation' => 'Jn.',
            'order' => 43,
        ]);

        BibleVerse::create([
            'version_id' => $version->id,
            'book_id' => $book->id,
            'chapter' => 3,
            'number' => 16,
            'content' => 'Porque de tal manera amó Dios al mundo...',
        ]);

        // 2. Setup active and inactive creeds
        $this->activeCreed = Creed::factory()->create([
            'name' => 'La Trinidad',
            'short_description' => 'Un solo Dios en tres personas.',
            'long_description' => 'Creemos firmemente en el Padre, el Hijo y el Espíritu Santo...',
            'bible_references' => 'Juan 3:16',
            'is_active' => true,
        ]);

        $this->inactiveCreed = Creed::factory()->create([
            'name' => 'Doctrina Oculta',
            'short_description' => 'Próximamente.',
            'long_description' => 'Esta doctrina no está publicada todavía.',
            'is_active' => false,
        ]);
    }

    /**
     * Test active creed detail page loads successfully and shows contents.
     */
    public function test_active_creed_page_renders_successfully(): void
    {
        $response = $this->get(route('creeds.show', $this->activeCreed));

        $response->assertStatus(200);
        $response->assertSee('La Trinidad');
        $response->assertSee('Un solo Dios en tres personas.');
        $response->assertSee('Creemos firmemente en el Padre, el Hijo y el Espíritu Santo...');
        $response->assertSee('Juan 3:16');
    }

    /**
     * Test inactive creed detail page returns 404.
     */
    public function test_inactive_creed_page_returns_404(): void
    {
        $response = $this->get(route('creeds.show', $this->inactiveCreed));

        $response->assertStatus(404);
    }

    /**
     * Test non-existent creed returns 404.
     */
    public function test_non_existent_creed_returns_404(): void
    {
        $response = $this->get('/credos/9999');

        $response->assertStatus(404);
    }
}
