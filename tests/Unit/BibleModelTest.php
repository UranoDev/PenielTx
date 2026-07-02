<?php

namespace Tests\Unit;

use App\Models\BibleBook;
use App\Models\BibleVerse;
use App\Models\BibleVersion;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BibleModelTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that Bible versions, books, and verses can be created and relate properly.
     */
    public function test_bible_models_relations(): void
    {
        // 1. Create version
        $version = BibleVersion::create([
            'code' => 'rv60',
            'name' => 'Reina-Valera 1960',
            'api_id' => '59db411265ebfd97-01',
        ]);

        // 2. Create book
        $book = BibleBook::create([
            'code' => 'JHN',
            'name' => 'Juan',
            'abbreviation' => 'Jn.',
            'testament' => 'new',
            'order' => 43,
        ]);

        // 3. Create verse
        $verse = BibleVerse::create([
            'version_id' => $version->id,
            'book_id' => $book->id,
            'chapter' => 3,
            'number' => 16,
            'content' => 'Porque de tal manera amó Dios al mundo...',
        ]);

        // 4. Assert relations
        $this->assertEquals('rv60', $verse->version->code);
        $this->assertEquals('JHN', $verse->book->code);

        $this->assertCount(1, $version->verses);
        $this->assertCount(1, $book->verses);

        $this->assertEquals('Porque de tal manera amó Dios al mundo...', $version->verses->first()->content);
        $this->assertEquals('Porque de tal manera amó Dios al mundo...', $book->verses->first()->content);
    }
}
