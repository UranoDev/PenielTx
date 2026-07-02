<?php

namespace Tests\Unit;

use App\Models\BibleBook;
use App\Models\BibleVerse;
use App\Models\BibleVersion;
use App\Models\Creed;
use Database\Seeders\CreedSeeder;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CreedTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that we can create a creed and retrieve its values.
     */
    public function test_creed_can_be_created_and_attributes_are_cast(): void
    {
        $creed = Creed::factory()->create([
            'name' => 'El Amor de Dios',
            'short_description' => 'Dios nos amó primero.',
            'long_description' => 'La demostración del amor de Dios hacia la humanidad...',
            'is_active' => true,
        ]);

        $this->assertDatabaseHas('creeds', [
            'name' => 'El Amor de Dios',
            'short_description' => 'Dios nos amó primero.',
            'long_description' => 'La demostración del amor de Dios hacia la humanidad...',
        ]);

        $this->assertIsBool($creed->is_active);
        $this->assertTrue($creed->is_active);
    }

    /**
     * Test relationships are defined on Creed model.
     */
    public function test_creed_has_bible_verses_relationship(): void
    {
        $creed = new Creed;

        $this->assertInstanceOf(BelongsToMany::class, $creed->bibleVerses());
    }

    /**
     * Test that Creed can belong to many BibleVerses.
     */
    public function test_creed_belongs_to_many_bible_verses(): void
    {
        // 1. Create version, book, and verses
        $version = BibleVersion::create([
            'code' => 'rv60',
            'name' => 'Reina-Valera 1960',
        ]);

        $book = BibleBook::create([
            'code' => 'JHN',
            'name' => 'Juan',
            'order' => 43,
        ]);

        $verse1 = BibleVerse::create([
            'version_id' => $version->id,
            'book_id' => $book->id,
            'chapter' => 3,
            'number' => 16,
            'content' => 'Porque de tal manera amó Dios al mundo...',
        ]);

        $verse2 = BibleVerse::create([
            'version_id' => $version->id,
            'book_id' => $book->id,
            'chapter' => 3,
            'number' => 17,
            'content' => 'Porque no envió Dios a su Hijo al mundo para condenar...',
        ]);

        $creed = Creed::factory()->create();

        // Attach verses
        $creed->bibleVerses()->attach([$verse1->id, $verse2->id]);

        $this->assertCount(2, $creed->bibleVerses);
        $this->assertTrue($creed->bibleVerses->contains($verse1));
        $this->assertTrue($creed->bibleVerses->contains($verse2));
    }

    /**
     * Test that CreedSeeder successfully populates creeds table and relationships.
     */
    public function test_creed_seeder_populates_creeds(): void
    {
        $this->seed(CreedSeeder::class);

        $this->assertDatabaseCount('creeds', 5);

        $this->assertDatabaseHas('creeds', [
            'name' => 'Las Sagradas Escrituras (La Biblia)',
        ]);

        $creed = Creed::where('name', 'Las Sagradas Escrituras (La Biblia)')->first();
        $this->assertNotEmpty($creed->bibleVerses);
    }
}
