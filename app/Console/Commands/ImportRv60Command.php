<?php

namespace App\Console\Commands;

use App\Models\BibleBook;
use App\Models\BibleVerse;
use App\Models\BibleVersion;

class ImportRv60Command extends BaseImportBibleCommand
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'bible:import-rv60';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Importa la versión de la Biblia Reina Valera 1960 (RVR1960)';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $this->info('Iniciando importación de Reina Valera 1960...');

        // 1. Ensure version exists
        $version = BibleVersion::updateOrCreate(
            ['code' => 'rv60'],
            [
                'name' => 'Reina-Valera 1960',
                'api_id' => '59db411265ebfd97-01', // ABS api.bible ID for RVR1960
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

            // Limit to selective books of interest for faster seed and api quota limits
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
                    // Limit to first 3 chapters of each book for seed speed
                    if ((int) $apiChapter['number'] > 3) {
                        continue;
                    }

                    $apiVerses = $this->apiService->getVerses($bibleApiId, $apiChapter['id']);
                    foreach ($apiVerses as $apiVerse) {
                        // Limit to first 10 verses per chapter for speed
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
                ['book_code' => 'GEN', 'chapter' => 1, 'number' => 1, 'content' => 'En el principio creó Dios los cielos y la tierra.'],
                ['book_code' => 'JHN', 'chapter' => 3, 'number' => 16, 'content' => 'Porque de tal manera amó Dios al mundo, que ha dado a su Hijo unigénito, para que todo aquel que en él cree, no se pierda, mas tenga vida eterna.'],
                ['book_code' => 'ROM', 'chapter' => 8, 'number' => 28, 'content' => 'Y sabemos que a los que aman a Dios, todas las cosas les ayudan a bien, esto es, a los que conforme a su propósito son llamados.'],
                ['book_code' => 'PHP', 'chapter' => 4, 'number' => 13, 'content' => 'Todo lo puedo en Cristo que me fortalece.'],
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

        $this->info('¡Importación de Reina Valera 1960 finalizada con éxito!');
    }
}
