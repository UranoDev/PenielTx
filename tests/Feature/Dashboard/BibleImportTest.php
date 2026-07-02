<?php

namespace Tests\Feature\Dashboard;

use App\Models\BibleBook;
use App\Models\BibleVerse;
use App\Models\BibleVersion;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class BibleImportTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that bible:import-rv60 command populates books and verses.
     */
    public function test_rv60_importer_command_executes_successfully(): void
    {
        $exitCode = Artisan::call('bible:import-rv60');

        $this->assertEquals(0, $exitCode);

        // Verify version exists
        $version = BibleVersion::where('code', 'rv60')->first();
        $this->assertNotNull($version);
        $this->assertEquals('Reina-Valera 1960', $version->name);

        // Verify books count is exactly 66
        $this->assertEquals(66, BibleBook::count());

        // Verify Genesis exists
        $genesis = BibleBook::where('code', 'GEN')->first();
        $this->assertNotNull($genesis);
        $this->assertEquals('Génesis', $genesis->name);

        // Verify some fallback verses exist
        $versesCount = BibleVerse::where('version_id', $version->id)->count();
        $this->assertGreaterThan(0, $versesCount);

        // Verify John 3:16 exists for RV60
        $john = BibleBook::where('code', 'JHN')->first();
        $john316 = BibleVerse::where([
            'version_id' => $version->id,
            'book_id' => $john->id,
            'chapter' => 3,
            'number' => 16,
        ])->first();

        $this->assertNotNull($john316);
        $this->assertStringContainsString('Porque de tal manera amó Dios', $john316->content);
    }

    /**
     * Test that bible:import-ntv command populates books and verses.
     */
    public function test_ntv_importer_command_executes_successfully(): void
    {
        $exitCode = Artisan::call('bible:import-ntv');

        $this->assertEquals(0, $exitCode);

        // Verify version exists
        $version = BibleVersion::where('code', 'ntv')->first();
        $this->assertNotNull($version);
        $this->assertEquals('Nueva Traducción Viviente', $version->name);

        // Verify books count is exactly 66
        $this->assertEquals(66, BibleBook::count());

        // Verify some fallback verses exist
        $versesCount = BibleVerse::where('version_id', $version->id)->count();
        $this->assertGreaterThan(0, $versesCount);

        // Verify John 3:16 exists for NTV
        $john = BibleBook::where('code', 'JHN')->first();
        $john316 = BibleVerse::where([
            'version_id' => $version->id,
            'book_id' => $john->id,
            'chapter' => 3,
            'number' => 16,
        ])->first();

        $this->assertNotNull($john316);
        $this->assertStringContainsString('Pues Dios amó tanto al mundo', $john316->content);
    }
}
