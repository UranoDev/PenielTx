<?php

namespace Tests\Unit;

use Tests\TestCase;

class LanguageStructureTest extends TestCase
{
    /**
     * Test that the Spanish language file exists and has correct structure.
     */
    public function test_spanish_language_file_exists_and_has_required_keys(): void
    {
        $filePath = base_path('lang/es/messages.php');
        
        $this->assertFileExists($filePath);
        
        $translations = require $filePath;
        
        $this->assertIsArray($translations);
        $this->assertArrayHasKey('home', $translations);
        $this->assertArrayHasKey('about_us', $translations);
        $this->assertArrayHasKey('ministries', $translations);
        $this->assertArrayHasKey('resources', $translations);
        $this->assertArrayHasKey('donations', $translations);
        $this->assertArrayHasKey('contact', $translations);
        $this->assertArrayHasKey('i_am_new', $translations);
        $this->assertArrayHasKey('days', $translations);
        
        $this->assertEquals('Inicio', $translations['home']);
    }
}
