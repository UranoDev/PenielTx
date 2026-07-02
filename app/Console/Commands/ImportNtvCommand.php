<?php

namespace App\Console\Commands;

use App\Models\BibleBook;
use App\Models\BibleVerse;
use App\Models\BibleVersion;

class ImportNtvCommand extends BaseImportBibleCommand
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'bible:import-ntv';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Importa la versión de la Biblia Nueva Traducción Viviente (NTV)';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $this->info('Iniciando importación de Nueva Traducción Viviente...');

        // 1. Ensure version exists
        $version = BibleVersion::updateOrCreate(
            ['code' => 'ntv'],
            [
                'name' => 'Nueva Traducción Viviente',
                'api_id' => '0612623d7d64cb93-01', // ABS api.bible ID for NTV or similar
            ]
        );

        // 2. Import standard books list
        $this->info('Sincronizando los 66 libros de la Biblia...');
        $this->importBooks();

        // 3. Try fetching from api.bible
        $bibleApiId = $version->api_id;
        $apiBooks = $this->apiService->getBooks($bibleApiId);

        if (! empty($apiBooks)) {
            $this->info('Conectado a la API. Sincronizando versículos desde api.bible...');

            $importBookCodes = ['GEN', 'PSA', 'JHN', 'ROM', 'PHP'];

            foreach ($apiBooks as $apiBook) {
                if (! in_array($apiBook['id'], $importBookCodes)) {
                    continue;
                }

                $this->info("Importando pasajes de: {$apiBook['name']}...");
                $bookModel = BibleBook::where('code', $apiBook['id'])->first();
                if (! $bookModel) {
                    continue;
                }

                $apiChapters = $this->apiService->getChapters($bibleApiId, $apiBook['id']);
                foreach ($apiChapters as $apiChapter) {
                    if ((int) $apiChapter['number'] > 3) {
                        continue;
                    }

                    $apiVerses = $this->apiService->getVerses($bibleApiId, $apiChapter['id']);
                    foreach ($apiVerses as $apiVerse) {
                        if ((int) $apiVerse['number'] > 10) {
                            continue;
                        }

                        $apiVerseData = $this->apiService->getVerse($bibleApiId, $apiVerse['id']);
                        if ($apiVerseData) {
                            $cleanContent = strip_tags($apiVerseData['content']);

                            BibleVerse::updateOrCreate(
                                [
                                    'version_id' => $version->id,
                                    'book_id' => $bookModel->id,
                                    'chapter' => (int) $apiChapter['number'],
                                    'number' => (int) $apiVerse['number'],
                                ],
                                [
                                    'content' => trim($cleanContent),
                                ]
                            );
                        }
                    }
                }
            }
        } else {
            $this->warn('No se pudo conectar a la API (o no hay API key). Cargando versículos clave locales (offline)...');

            $fallbackVerses = [
                ['book_code' => 'GEN', 'chapter' => 1, 'number' => 1, 'content' => 'En el principio, Dios creó los cielos y la tierra.'],
                ['book_code' => 'JHN', 'chapter' => 3, 'number' => 16, 'content' => 'Pues Dios amó tanto al mundo que dio a su único Hijo, para que todo el que crea en él no se pierda, sino que tenga vida eterna.'],
                ['book_code' => 'ROM', 'chapter' => 8, 'number' => 28, 'content' => 'Y sabemos que Dios hace que todas las cosas cooperen para el bien de quienes lo aman y son llamados según el propósito que él tiene para ellos.'],
                ['book_code' => 'PHP', 'chapter' => 4, 'number' => 13, 'content' => 'Pues todo lo puedo hacer por medio de Cristo, quien me da las fuerzas.'],
            ];

            foreach ($fallbackVerses as $fv) {
                $bookModel = BibleBook::where('code', $fv['book_code'])->first();
                if ($bookModel) {
                    BibleVerse::updateOrCreate(
                        [
                            'version_id' => $version->id,
                            'book_id' => $bookModel->id,
                            'chapter' => $fv['chapter'],
                            'number' => $fv['number'],
                        ],
                        [
                            'content' => $fv['content'],
                        ]
                    );
                }
            }
        }

        $this->info('¡Importación de Nueva Traducción Viviente finalizada con éxito!');
    }
}
