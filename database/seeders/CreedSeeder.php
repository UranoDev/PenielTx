<?php

namespace Database\Seeders;

use App\Models\BibleBook;
use App\Models\BibleVerse;
use App\Models\BibleVersion;
use App\Models\Creed;
use App\Services\BibleReferenceParser;
use Illuminate\Database\Seeder;

class CreedSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Ensure Bible Version (rv60) exists
        $version = BibleVersion::updateOrCreate(
            ['code' => 'rv60'],
            [
                'name' => 'Reina-Valera 1960',
                'api_id' => '59db411265ebfd97-01',
            ]
        );

        // Define books with abbreviations for references to resolve
        $booksData = [
            ['code' => '2TI', 'name' => '2 Timoteo', 'abbreviation' => '2 Tim.', 'testament' => 'new', 'order' => 55],
            ['code' => '2PE', 'name' => '2 Pedro', 'abbreviation' => '2 Pe.', 'testament' => 'new', 'order' => 61],
            ['code' => 'PSA', 'name' => 'Salmos', 'abbreviation' => 'Sal.', 'testament' => 'old', 'order' => 19],
            ['code' => 'MAT', 'name' => 'Mateo', 'abbreviation' => 'Mt.', 'testament' => 'new', 'order' => 40],
            ['code' => '2CO', 'name' => '2 Corintios', 'abbreviation' => '2 Co.', 'testament' => 'new', 'order' => 47],
            ['code' => 'JHN', 'name' => 'Juan', 'abbreviation' => 'Jn.', 'testament' => 'new', 'order' => 43],
            ['code' => 'EPH', 'name' => 'Efesios', 'abbreviation' => 'Ef.', 'testament' => 'new', 'order' => 49],
            ['code' => 'ROM', 'name' => 'Romanos', 'abbreviation' => 'Ro.', 'testament' => 'new', 'order' => 45],
            ['code' => 'GAL', 'name' => 'Gálatas', 'abbreviation' => 'Gál.', 'testament' => 'new', 'order' => 48],
            ['code' => 'ACT', 'name' => 'Hechos', 'abbreviation' => 'Hch.', 'testament' => 'new', 'order' => 44],
        ];

        foreach ($booksData as $bookData) {
            BibleBook::updateOrCreate(['code' => $bookData['code']], $bookData);
        }

        // Define verses content to make sure parser finds them
        $versesData = [
            // 2 Timoteo 3:16-17
            ['book_code' => '2TI', 'chapter' => 3, 'number' => 16, 'content' => 'Toda la Escritura es inspirada por Dios, y útil para enseñar, para redargüir, para corregir, para instruir en justicia,'],
            ['book_code' => '2TI', 'chapter' => 3, 'number' => 17, 'content' => 'a fin de que el hombre de Dios sea perfecto, enteramente preparado para toda buena obra.'],
            // 2 Pedro 1:20-21
            ['book_code' => '2PE', 'chapter' => 1, 'number' => 20, 'content' => 'entendiendo primero esto, que ninguna profecía de la Escritura es de interpretación privada,'],
            ['book_code' => '2PE', 'chapter' => 1, 'number' => 21, 'content' => 'porque nunca la profecía fue traída por voluntad humana, sino que los santos hombres de Dios hablaron siendo inspirados por el Espíritu Santo.'],
            // Salmos 119:105
            ['book_code' => 'PSA', 'chapter' => 119, 'number' => 105, 'content' => 'Lámpara es a mis pies tu palabra, y lumbrera a mi camino.'],
            // Mateo 28:18-20
            ['book_code' => 'MAT', 'chapter' => 28, 'number' => 18, 'content' => 'Y Jesús se acercó y les habló diciendo: Toda potestad me es dada en el cielo y en la tierra.'],
            ['book_code' => 'MAT', 'chapter' => 28, 'number' => 19, 'content' => 'Por tanto, id, y haced discípulos a todas las naciones, bautizándolos en el nombre del Padre, y del Hijo, y del Espíritu Santo;'],
            ['book_code' => 'MAT', 'chapter' => 28, 'number' => 20, 'content' => 'enseñándoles que guarden todas las cosas que os he mandado; y he aquí yo estoy con vosotros todos los días, hasta el fin del mundo. Amén.'],
            // 2 Corintios 13:14
            ['book_code' => '2CO', 'chapter' => 13, 'number' => 14, 'content' => 'La gracia del Señor Jesucristo, el amor de Dios, y la comunión del Espíritu Santo sean con todos vosotros. Amén.'],
            // Juan 10:30
            ['book_code' => 'JHN', 'chapter' => 10, 'number' => 30, 'content' => 'Yo y el Padre uno somos.'],
            // Efesios 2:8-9
            ['book_code' => 'EPH', 'chapter' => 2, 'number' => 8, 'content' => 'Porque por gracia sois salvos por medio de la fe; y esto no de vosotros, pues es don de Dios;'],
            ['book_code' => 'EPH', 'chapter' => 2, 'number' => 9, 'content' => 'no por obras, para que nadie se gloríe.'],
            // Romanos 5:8
            ['book_code' => 'ROM', 'chapter' => 5, 'number' => 8, 'content' => 'Mas Dios muestra su amor para con nosotros, en que siendo aún pecadores, Cristo murió por nosotros.'],
            // Juan 14:6
            ['book_code' => 'JHN', 'chapter' => 14, 'number' => 6, 'content' => 'Jesús le dijo: Yo soy el camino, y la verdad, y la vida; nadie viene al Padre, sino por mí.'],
            // Juan 16:8
            ['book_code' => 'JHN', 'chapter' => 16, 'number' => 8, 'content' => 'Y cuando él venga, convencerá al mundo de pecado, de justicia y de juicio.'],
            // Romanos 8:9
            ['book_code' => 'ROM', 'chapter' => 8, 'number' => 9, 'content' => 'Mas vosotros no vivís según la carne, sino según el Espíritu, si es que el Espíritu de Dios mora en vosotros. Y si alguno no tiene el Espíritu de Cristo, no es de él.'],
            // Gálatas 5:22-23
            ['book_code' => 'GAL', 'chapter' => 5, 'number' => 22, 'content' => 'Mas el fruto del Espíritu es amor, gozo, paz, paciencia, benignidad, bondad, fe,'],
            ['book_code' => 'GAL', 'chapter' => 5, 'number' => 23, 'content' => 'mansedumbre, templanza; contra tales cosas no hay ley.'],
            // Efesios 1:22-23
            ['book_code' => 'EPH', 'chapter' => 1, 'number' => 22, 'content' => 'y sometió todas las cosas bajo sus pies, y lo dio por cabeza sobre todas las cosas a la iglesia,'],
            ['book_code' => 'EPH', 'chapter' => 1, 'number' => 23, 'content' => 'la cual es su cuerpo, la plenitud de Aquel que todo lo llena en todo.'],
            // Hechos 2:42
            ['book_code' => 'ACT', 'chapter' => 2, 'number' => 42, 'content' => 'Y perseveraban en la doctrina de los apóstoles, en la comunión unos con otros, en el partimiento del pan y en las oraciones.'],
        ];

        foreach ($versesData as $verseData) {
            $book = BibleBook::where('code', $verseData['book_code'])->first();
            if ($book) {
                BibleVerse::updateOrCreate(
                    [
                        'version_id' => $version->id,
                        'book_id' => $book->id,
                        'chapter' => $verseData['chapter'],
                        'number' => $verseData['number'],
                    ],
                    [
                        'content' => $verseData['content'],
                    ]
                );
            }
        }

        // Define the 5 creeds
        $creeds = [
            [
                'name' => 'Las Sagradas Escrituras (La Biblia)',
                'short_description' => 'La Biblia es la revelación escrita de Dios para la humanidad, inspirada por el Espíritu Santo y autoridad suprema.',
                'long_description' => 'La Biblia es la revelación escrita de Dios para la humanidad. Creemos que fue inspirada en su totalidad por el Espíritu Santo, escrita por autores humanos sin error en sus manuscritos originales. Es la autoridad suprema, definitiva y suficiente para todo aspecto de la fe y la práctica de la vida cristiana. No añadimos ni quitamos nada de su enseñanza eterna.',
                'image_path' => 'https://images.unsplash.com/photo-1507434965515-61970f2bd7c6?q=80&w=600&auto=format&fit=crop',
                'is_active' => true,
                'references' => ['2 Timoteo 3:16-17', '2 Pedro 1:20-21', 'Salmo 119:105'],
            ],
            [
                'name' => 'La Trinidad de Dios',
                'short_description' => 'Creemos en un solo Dios verdadero, que coexiste en unidad perfecta en tres personas divinas: Padre, Hijo y Espíritu Santo.',
                'long_description' => 'Creemos en un solo Dios verdadero, infinito, eterno, soberano y autoexistente, que coexiste en unidad perfecta e indivisible en tres personas divinas: Dios el Padre, Dios el Hijo (Jesucristo) y Dios el Espíritu Santo. Cada uno tiene exactamente los mismos atributos divinos eternos, poder y majestad, mereciendo la misma adoración, obediencia y entrega por igual.',
                'image_path' => 'https://images.unsplash.com/photo-1461360370896-922624d12aa1?q=80&w=600&auto=format&fit=crop',
                'is_active' => true,
                'references' => ['Mateo 28:19', '2 Corintios 13:14', 'Juan 10:30'],
            ],
            [
                'name' => 'Jesucristo y Salvación por Gracia',
                'short_description' => 'La salvación es un don gratuito de Dios mediante la fe en la muerte y resurrección de Jesucristo.',
                'long_description' => 'Sostenemos que la salvación del ser humano es enteramente un don gratuito de Dios (gracia), otorgado soberanamente a todo aquel que se arrepiente de sus pecados y confía con fe exclusiva en la muerte redentora y resurrección corporal de Jesucristo. La salvación no es por esfuerzos morales, ceremonias sacramentales ni obras de caridad humana; Jesús pagó por completo nuestra deuda en la cruz.',
                'image_path' => 'https://images.unsplash.com/photo-1515003197210-e0cd71810b5f?q=80&w=600&auto=format&fit=crop',
                'is_active' => true,
                'references' => ['Efesios 2:8-9', 'Romanos 5:8', 'Juan 14:6'],
            ],
            [
                'name' => 'El Espíritu Santo',
                'short_description' => 'El Espíritu Santo mora permanentemente en el creyente, capacitándole, guiándole y otorgándole dones para el servicio.',
                'long_description' => 'El Espíritu Santo convence al mundo de pecado, de justicia y de juicio. Creemos que Él mora permanentemente en el creyente desde el instante de su nuevo nacimiento, capacitándole, guiándole a toda verdad y sellándole para el día de la redención. Produce en nosotros el carácter de Cristo (el fruto del Espíritu) y otorga dones espirituales para el servicio de edificación y misiones.',
                'image_path' => 'https://images.unsplash.com/photo-1518005020951-eccb494ad742?q=80&w=600&auto=format&fit=crop',
                'is_active' => true,
                'references' => ['Juan 16:8', 'Romanos 8:9', 'Gálatas 5:22-23'],
            ],
            [
                'name' => 'La Iglesia y su Comisión',
                'short_description' => 'La Iglesia es el cuerpo de Cristo en la tierra, llamada a adorar, edificar y predicar el evangelio a todas las naciones.',
                'long_description' => 'La Iglesia universal está compuesta por todos aquellos que han sido regenerados por el Espíritu Santo mediante la fe en Jesús. La iglesia local es la expresión visible de este cuerpo, reuniéndose para la edificación mutua en adoración, estudio bíblico, práctica del amor y las ordenanzas dadas por Jesús (el Bautismo por inmersión y la Cena del Señor). Estamos llamados a predicar el evangelio a todo el mundo.',
                'image_path' => 'https://images.unsplash.com/photo-1519491050282-cf00c82424b4?q=80&w=600&auto=format&fit=crop',
                'is_active' => true,
                'references' => ['Mateo 28:18-20', 'Efesios 1:22-23', 'Hechos 2:42'],
            ],
        ];

        $parser = new BibleReferenceParser;

        foreach ($creeds as $creedData) {
            $references = $creedData['references'];
            unset($creedData['references']);

            $creedData['bible_references'] = implode(', ', $references);

            // Create or update creed
            $creed = Creed::updateOrCreate(
                ['name' => $creedData['name']],
                $creedData
            );

            // Parse references and attach verses
            $verseIds = [];
            foreach ($references as $ref) {
                $result = $parser->parse($ref, 'rv60');
                if ($result['success']) {
                    foreach ($result['verses'] as $v) {
                        $verseIds[] = $v->id;
                    }
                }
            }

            // Sync verses to this creed
            $creed->bibleVerses()->sync(array_unique($verseIds));
        }
    }
}
