<?php

namespace Tests\Feature\Dashboard;

use App\Models\BibleBook;
use App\Models\BibleVerse;
use App\Models\BibleVersion;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Blade;
use Tests\TestCase;

class BibleTooltipTest extends TestCase
{
    use RefreshDatabase;

    protected BibleVersion $version;

    protected BibleBook $book;

    protected function setUp(): void
    {
        parent::setUp();

        $this->version = BibleVersion::create([
            'code' => 'rv60',
            'name' => 'Reina-Valera 1960',
        ]);

        $this->book = BibleBook::create([
            'code' => 'JHN',
            'name' => 'Juan',
            'abbreviation' => 'Jn.',
            'testament' => 'new',
            'order' => 43,
        ]);

        BibleVerse::create([
            'version_id' => $this->version->id,
            'book_id' => $this->book->id,
            'chapter' => 3,
            'number' => 16,
            'content' => 'Porque de tal manera amó Dios al mundo...',
        ]);
    }

    /**
     * Test that the bible tooltip component renders correctly when reference is valid.
     */
    public function test_tooltip_component_renders_success_view(): void
    {
        $rendered = Blade::render('<x-bible-tooltip reference="Juan 3:16" />');

        $this->assertStringContainsString('Juan 3:16', $rendered);
        $this->assertStringContainsString('Porque de tal manera amó Dios al mundo...', $rendered);
        $this->assertNotEmpty($rendered);
    }

    /**
     * Test that the bible tooltip component renders an error tooltip when reference is invalid.
     */
    public function test_tooltip_component_renders_error_view(): void
    {
        $rendered = Blade::render('<x-bible-tooltip reference="Inexistente 1:1" />');

        $this->assertStringContainsString('Inexistente 1:1', $rendered);
        $this->assertStringContainsString('No se pudo encontrar el libro', $rendered);
    }
}
