<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;

class BibleApiService
{
    protected string $apiKey;

    protected string $baseUrl = 'https://api.scripture.api.bible/v1';

    public function __construct()
    {
        // Get API key from env or settings helper safely
        $this->apiKey = env('BIBLE_API_KEY') ?: '';

        if (empty($this->apiKey) && Schema::hasTable('settings')) {
            $this->apiKey = setting('bible_api_key', '');
        }
    }

    /**
     * Get list of all available Bibles.
     */
    public function getBibles()
    {
        $response = Http::withHeaders([
            'api-key' => $this->apiKey,
        ])->get("{$this->baseUrl}/bibles");

        return $response->successful() ? $response->json('data') : [];
    }

    /**
     * Get books of a specific Bible version.
     */
    public function getBooks(string $bibleId)
    {
        $response = Http::withHeaders([
            'api-key' => $this->apiKey,
        ])->get("{$this->baseUrl}/bibles/{$bibleId}/books");

        return $response->successful() ? $response->json('data') : [];
    }

    /**
     * Get chapters of a specific book.
     */
    public function getChapters(string $bibleId, string $bookId)
    {
        $response = Http::withHeaders([
            'api-key' => $this->apiKey,
        ])->get("{$this->baseUrl}/bibles/{$bibleId}/books/{$bookId}/chapters");

        return $response->successful() ? $response->json('data') : [];
    }

    /**
     * Get verses of a specific chapter.
     */
    public function getVerses(string $bibleId, string $chapterId)
    {
        $response = Http::withHeaders([
            'api-key' => $this->apiKey,
        ])->get("{$this->baseUrl}/bibles/{$bibleId}/chapters/{$chapterId}/verses");

        return $response->successful() ? $response->json('data') : [];
    }

    /**
     * Get details (including content) of a specific verse.
     */
    public function getVerse(string $bibleId, string $verseId)
    {
        $response = Http::withHeaders([
            'api-key' => $this->apiKey,
        ])->get("{$this->baseUrl}/bibles/{$bibleId}/verses/{$verseId}", [
            'content-type' => 'text',
            'include-notes' => 'false',
            'include-titles' => 'false',
            'include-chapter-numbers' => 'false',
            'include-verse-numbers' => 'false',
        ]);

        return $response->successful() ? $response->json('data') : null;
    }
}
