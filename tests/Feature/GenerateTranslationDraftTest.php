<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Artisan;

class GenerateTranslationDraftTest extends TestCase
{
    protected string $tempEsPath;
    protected string $tempEnPath;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->tempEsPath = base_path('lang/es');
        $this->tempEnPath = base_path('lang/en');
    }

    /**
     * Test the translation draft generation command.
     */
    public function test_artisan_command_generates_english_translation_draft(): void
    {
        // 1. Ensure es and en folders and files are in place or generated
        $this->assertFileExists($this->tempEsPath . '/messages.php');
        
        // 2. Run the command with --force to regenerate
        $exitCode = Artisan::call('i18n:generate-draft', ['--force' => true]);
        
        $this->assertEquals(0, $exitCode);
        
        // 3. Verify English file exists and matches key translations
        $enFilePath = $this->tempEnPath . '/messages.php';
        $this->assertFileExists($enFilePath);
        
        $enTranslations = require $enFilePath;
        $this->assertIsArray($enTranslations);
        $this->assertEquals('Home', $enTranslations['home']);
        $this->assertEquals('About Us', $enTranslations['about_us']);
        $this->assertEquals('Sunday', $enTranslations['days']['Sunday']);
    }
}
