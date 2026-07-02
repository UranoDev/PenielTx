<?php

namespace App\Services;

use App\Models\BibleBook;
use App\Models\BibleVerse;
use App\Models\BibleVersion;

class BibleReferenceParser
{
    /**
     * Parse a reference string like "Juan 3:16-17" and retrieve matching verses.
     *
     * @param  string  $reference  e.g., "Juan 3:16" or "Jn 3:16-18"
     * @param  string  $versionCode  e.g., "rv60" or "ntv"
     */
    public function parse(string $reference, string $versionCode = 'rv60'): array
    {
        $reference = trim($reference);

        // Match regex: Book Chapter:Start[-End]
        if (! preg_match('/^(.+?)\s+(\d+)\s*:\s*(\d+)(?:\s*-\s*(\d+))?$/u', $reference, $matches)) {
            return [
                'success' => false,
                'message' => 'El formato de la referencia es inválido. Ejemplos válidos: "Juan 3:16", "Juan 3:16-17".',
            ];
        }

        $bookName = trim($matches[1]);
        $chapter = (int) $matches[2];
        $startVerse = (int) $matches[3];
        $endVerse = isset($matches[4]) ? (int) $matches[4] : $startVerse;

        // Ensure start verse is less than or equal to end verse
        if ($startVerse > $endVerse) {
            $temp = $startVerse;
            $startVerse = $endVerse;
            $endVerse = $temp;
        }

        // Find the Bible Version
        $version = BibleVersion::where('code', $versionCode)->first();
        if (! $version) {
            return [
                'success' => false,
                'message' => "La versión de la Biblia '{$versionCode}' no está instalada.",
            ];
        }

        // Find the Bible Book
        // Try matching exact name, code, abbreviation, or cleaned abbreviation
        $book = BibleBook::where('name', 'like', $bookName)
            ->orWhere('code', 'like', $bookName)
            ->orWhere('abbreviation', 'like', $bookName)
            ->orWhere('abbreviation', 'like', rtrim($bookName, '.').'.')
            ->first();

        if (! $book) {
            // Try matching case-insensitively
            $book = BibleBook::whereRaw('LOWER(name) = ?', [strtolower($bookName)])
                ->orWhereRaw('LOWER(code) = ?', [strtolower($bookName)])
                ->orWhereRaw('LOWER(REPLACE(abbreviation, \'.\', \'\')) = ?', [strtolower(rtrim($bookName, '.'))])
                ->first();
        }

        if (! $book) {
            return [
                'success' => false,
                'message' => "No se pudo encontrar el libro '{$bookName}'.",
            ];
        }

        // Query verses in range
        $verses = BibleVerse::where('version_id', $version->id)
            ->where('book_id', $book->id)
            ->where('chapter', $chapter)
            ->whereBetween('number', [$startVerse, $endVerse])
            ->orderBy('number')
            ->get();

        if ($verses->isEmpty()) {
            return [
                'success' => false,
                'message' => "No se encontraron versículos para la referencia '{$reference}'.",
            ];
        }

        // Generate combined formatted text
        $fullText = $verses->map(function ($v) {
            return $v->number.'. '.$v->content;
        })->implode(' ');

        return [
            'success' => true,
            'reference' => "{$book->name} {$chapter}:".($startVerse === $endVerse ? $startVerse : "{$startVerse}-{$endVerse}"),
            'book' => $book,
            'chapter' => $chapter,
            'start_verse' => $startVerse,
            'end_verse' => $endVerse,
            'version' => $version,
            'verses' => $verses,
            'full_text' => $fullText,
        ];
    }
}
