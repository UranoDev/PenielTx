<?php

namespace Tests\Unit;

use App\Models\BibleBook;
use App\Models\BibleVerse;
use App\Models\BibleVersion;
use App\Services\BibleReferenceParser;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BibleReferenceParserTest extends TestCase
{
    use RefreshDatabase;

    protected BibleReferenceParser $parser;

    protected BibleVersion $version;

    protected BibleBook $book;

    protected function setUp(): void
    {
        parent::setUp();
        $this->parser = new BibleReferenceParser;

        // Setup base structures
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

        // Create mock verses for Juan 3:16 and 3:17
        BibleVerse::create([
            'version_id' => $this->version->id,
            'book_id' => $this->book->id,
            'chapter' => 3,
            'number' => 16,
            'content' => 'Porque de tal manera amó Dios al mundo...',
        ]);

        BibleVerse::create([
            'version_id' => $this->version->id,
            'book_id' => $this->book->id,
            'chapter' => 3,
            'number' => 17,
            'content' => 'Porque no envió Dios a su Hijo al mundo para condenar...',
        ]);
    }

    /**
     * Test that we can parse a simple single verse reference.
     */
    public function test_parser_can_resolve_single_verse(): void
    {
        $result = $this->parser->parse('Juan 3:16');

        $this->assertTrue($result['success']);
        $this->assertEquals('Juan 3:16', $result['reference']);
        $this->assertEquals(3, $result['chapter']);
        $this->assertEquals(16, $result['start_verse']);
        $this->assertEquals(16, $result['end_verse']);
        $this->assertCount(1, $result['verses']);
        $this->assertEquals('16. Porque de tal manera amó Dios al mundo...', $result['full_text']);
    }

    /**
     * Test that we can parse a range of verses.
     */
    public function test_parser_can_resolve_verse_range(): void
    {
        $result = $this->parser->parse('Juan 3:16-17');

        $this->assertTrue($result['success']);
        $this->assertEquals('Juan 3:16-17', $result['reference']);
        $this->assertEquals(16, $result['start_verse']);
        $this->assertEquals(17, $result['end_verse']);
        $this->assertCount(2, $result['verses']);
        $this->assertEquals('16. Porque de tal manera amó Dios al mundo... 17. Porque no envió Dios a su Hijo al mundo para condenar...', $result['full_text']);
    }

    /**
     * Test that we can handle abbreviations and casing variations.
     */
    public function test_parser_handles_case_insensitivity_and_abbreviations(): void
    {
        // Try with abbreviation lowercase
        $resultAbbr = $this->parser->parse('jn 3:16');
        $this->assertTrue($resultAbbr['success']);

        // Try with dot abbreviation and spaces
        $resultDot = $this->parser->parse('Jn. 3 : 16 - 17');
        $this->assertTrue($resultDot['success']);
        $this->assertEquals(17, $resultDot['end_verse']);
    }

    /**
     * Test that parser returns clean errors for invalid data.
     */
    public function test_parser_returns_failure_for_invalid_data(): void
    {
        // Invalid format
        $resultFormat = $this->parser->parse('Juan 3');
        $this->assertFalse($resultFormat['success']);

        // Non-existent book
        $resultBook = $this->parser->parse('Inexistente 1:1');
        $this->assertFalse($resultBook['success']);

        // Non-existent verse
        $resultVerse = $this->parser->parse('Juan 3:99');
        $this->assertFalse($resultVerse['success']);
    }
}
