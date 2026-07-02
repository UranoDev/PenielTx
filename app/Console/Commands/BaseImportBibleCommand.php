<?php

namespace App\Console\Commands;

use App\Models\BibleBook;
use App\Services\BibleApiService;
use Illuminate\Console\Command;

abstract class BaseImportBibleCommand extends Command
{
    protected BibleApiService $apiService;

    public function __construct(BibleApiService $apiService)
    {
        parent::__construct();
        $this->apiService = $apiService;
    }

    /**
     * Import standard 66 books of the Bible.
     */
    protected function importBooks(): void
    {
        $books = [
            ['code' => 'GEN', 'name' => 'Génesis', 'abbreviation' => 'Gn.', 'testament' => 'old', 'order' => 1],
            ['code' => 'EXO', 'name' => 'Éxodo', 'abbreviation' => 'Éx.', 'testament' => 'old', 'order' => 2],
            ['code' => 'LEV', 'name' => 'Levítico', 'abbreviation' => 'Lv.', 'testament' => 'old', 'order' => 3],
            ['code' => 'NUM', 'name' => 'Números', 'abbreviation' => 'Nm.', 'testament' => 'old', 'order' => 4],
            ['code' => 'DEU', 'name' => 'Deuteronomio', 'abbreviation' => 'Dt.', 'testament' => 'old', 'order' => 5],
            ['code' => 'JOS', 'name' => 'Josué', 'abbreviation' => 'Jos.', 'testament' => 'old', 'order' => 6],
            ['code' => 'JDG', 'name' => 'Jueces', 'abbreviation' => 'Jue.', 'testament' => 'old', 'order' => 7],
            ['code' => 'RUT', 'name' => 'Rut', 'abbreviation' => 'Rt.', 'testament' => 'old', 'order' => 8],
            ['code' => '1SA', 'name' => '1 Samuel', 'abbreviation' => '1 Sm.', 'testament' => 'old', 'order' => 9],
            ['code' => '2SA', 'name' => '2 Samuel', 'abbreviation' => '2 Sm.', 'testament' => 'old', 'order' => 10],
            ['code' => '1KI', 'name' => '1 Reyes', 'abbreviation' => '1 Re.', 'testament' => 'old', 'order' => 11],
            ['code' => '2KI', 'name' => '2 Reyes', 'abbreviation' => '2 Re.', 'testament' => 'old', 'order' => 12],
            ['code' => '1CH', 'name' => '1 Crónicas', 'abbreviation' => '1 Cr.', 'testament' => 'old', 'order' => 13],
            ['code' => '2CH', 'name' => '2 Crónicas', 'abbreviation' => '2 Cr.', 'testament' => 'old', 'order' => 14],
            ['code' => 'EZR', 'name' => 'Esdras', 'abbreviation' => 'Esd.', 'testament' => 'old', 'order' => 15],
            ['code' => 'NEH', 'name' => 'Nehemías', 'abbreviation' => 'Neh.', 'testament' => 'old', 'order' => 16],
            ['code' => 'EST', 'name' => 'Ester', 'abbreviation' => 'Est.', 'testament' => 'old', 'order' => 17],
            ['code' => 'JOB', 'name' => 'Job', 'abbreviation' => 'Job', 'testament' => 'old', 'order' => 18],
            ['code' => 'PSA', 'name' => 'Salmos', 'abbreviation' => 'Sal.', 'testament' => 'old', 'order' => 19],
            ['code' => 'PRO', 'name' => 'Proverbios', 'abbreviation' => 'Pr.', 'testament' => 'old', 'order' => 20],
            ['code' => 'ECC', 'name' => 'Eclesiastés', 'abbreviation' => 'Ec.', 'testament' => 'old', 'order' => 21],
            ['code' => 'SNG', 'name' => 'Cantares', 'abbreviation' => 'Cant.', 'testament' => 'old', 'order' => 22],
            ['code' => 'ISA', 'name' => 'Isaías', 'abbreviation' => 'Is.', 'testament' => 'old', 'order' => 23],
            ['code' => 'JER', 'name' => 'Jeremías', 'abbreviation' => 'Jer.', 'testament' => 'old', 'order' => 24],
            ['code' => 'LAM', 'name' => 'Lamentaciones', 'abbreviation' => 'Lam.', 'testament' => 'old', 'order' => 25],
            ['code' => 'EZK', 'name' => 'Ezequiel', 'abbreviation' => 'Ez.', 'testament' => 'old', 'order' => 26],
            ['code' => 'DAN', 'name' => 'Daniel', 'abbreviation' => 'Dn.', 'testament' => 'old', 'order' => 27],
            ['code' => 'HOS', 'name' => 'Oseas', 'abbreviation' => 'Os.', 'testament' => 'old', 'order' => 28],
            ['code' => 'JOL', 'name' => 'Joel', 'abbreviation' => 'Jl.', 'testament' => 'old', 'order' => 29],
            ['code' => 'AMO', 'name' => 'Amós', 'abbreviation' => 'Am.', 'testament' => 'old', 'order' => 30],
            ['code' => 'OBD', 'name' => 'Abdías', 'abbreviation' => 'Ab.', 'testament' => 'old', 'order' => 31],
            ['code' => 'JON', 'name' => 'Jonás', 'abbreviation' => 'Jon.', 'testament' => 'old', 'order' => 32],
            ['code' => 'MIC', 'name' => 'Miqueas', 'abbreviation' => 'Mi.', 'testament' => 'old', 'order' => 33],
            ['code' => 'NAM', 'name' => 'Nahúm', 'abbreviation' => 'Nah.', 'testament' => 'old', 'order' => 34],
            ['code' => 'HAB', 'name' => 'Habacuc', 'abbreviation' => 'Hab.', 'testament' => 'old', 'order' => 35],
            ['code' => 'ZEP', 'name' => 'Sofonías', 'abbreviation' => 'Sof.', 'testament' => 'old', 'order' => 36],
            ['code' => 'HAG', 'name' => 'Hageo', 'abbreviation' => 'Hag.', 'testament' => 'old', 'order' => 37],
            ['code' => 'ZEC', 'name' => 'Zacarías', 'abbreviation' => 'Zac.', 'testament' => 'old', 'order' => 38],
            ['code' => 'MAL', 'name' => 'Malaquías', 'abbreviation' => 'Mal.', 'testament' => 'old', 'order' => 39],

            ['code' => 'MAT', 'name' => 'Mateo', 'abbreviation' => 'Mt.', 'testament' => 'new', 'order' => 40],
            ['code' => 'MRK', 'name' => 'Marcos', 'abbreviation' => 'Mc.', 'testament' => 'new', 'order' => 41],
            ['code' => 'LUK', 'name' => 'Lucas', 'abbreviation' => 'Lc.', 'testament' => 'new', 'order' => 42],
            ['code' => 'JHN', 'name' => 'Juan', 'abbreviation' => 'Jn.', 'testament' => 'new', 'order' => 43],
            ['code' => 'ACT', 'name' => 'Hechos', 'abbreviation' => 'Hch.', 'testament' => 'new', 'order' => 44],
            ['code' => 'ROM', 'name' => 'Romanos', 'abbreviation' => 'Ro.', 'testament' => 'new', 'order' => 45],
            ['code' => '1CO', 'name' => '1 Corintios', 'abbreviation' => '1 Co.', 'testament' => 'new', 'order' => 46],
            ['code' => '2CO', 'name' => '2 Corintios', 'abbreviation' => '2 Co.', 'testament' => 'new', 'order' => 47],
            ['code' => 'GAL', 'name' => 'Gálatas', 'abbreviation' => 'Gál.', 'testament' => 'new', 'order' => 48],
            ['code' => 'EPH', 'name' => 'Efesios', 'abbreviation' => 'Ef.', 'testament' => 'new', 'order' => 49],
            ['code' => 'PHP', 'name' => 'Filipenses', 'abbreviation' => 'Fil.', 'testament' => 'new', 'order' => 50],
            ['code' => 'COL', 'name' => 'Colosenses', 'abbreviation' => 'Col.', 'testament' => 'new', 'order' => 51],
            ['code' => '1TH', 'name' => '1 Tesalonicenses', 'abbreviation' => '1 Ts.', 'testament' => 'new', 'order' => 52],
            ['code' => '2TH', 'name' => '2 Tesalonicenses', 'abbreviation' => '2 Ts.', 'testament' => 'new', 'order' => 53],
            ['code' => '1TI', 'name' => '1 Timoteo', 'abbreviation' => '1 Tim.', 'testament' => 'new', 'order' => 54],
            ['code' => '2TI', 'name' => '2 Timoteo', 'abbreviation' => '2 Tim.', 'testament' => 'new', 'order' => 55],
            ['code' => 'TIT', 'name' => 'Tito', 'abbreviation' => 'Tit.', 'testament' => 'new', 'order' => 56],
            ['code' => 'PHM', 'name' => 'Filemón', 'abbreviation' => 'Flm.', 'testament' => 'new', 'order' => 57],
            ['code' => 'HEB', 'name' => 'Hebreos', 'abbreviation' => 'He.', 'testament' => 'new', 'order' => 58],
            ['code' => 'JAS', 'name' => 'Santiago', 'abbreviation' => 'Stg.', 'testament' => 'new', 'order' => 59],
            ['code' => '1PE', 'name' => '1 Pedro', 'abbreviation' => '1 Pe.', 'testament' => 'new', 'order' => 60],
            ['code' => '2PE', 'name' => '2 Pedro', 'abbreviation' => '2 Pe.', 'testament' => 'new', 'order' => 61],
            ['code' => '1JN', 'name' => '1 Juan', 'abbreviation' => '1 Jn.', 'testament' => 'new', 'order' => 62],
            ['code' => '2JN', 'name' => '2 Juan', 'abbreviation' => '2 Jn.', 'testament' => 'new', 'order' => 63],
            ['code' => '3JN', 'name' => '3 Juan', 'abbreviation' => '3 Jn.', 'testament' => 'new', 'order' => 64],
            ['code' => 'JUD', 'name' => 'Judas', 'abbreviation' => 'Jud.', 'testament' => 'new', 'order' => 65],
            ['code' => 'REV', 'name' => 'Apocalipsis', 'abbreviation' => 'Ap.', 'testament' => 'new', 'order' => 66],
        ];

        foreach ($books as $b) {
            BibleBook::updateOrCreate(
                ['code' => $b['code']],
                $b
            );
        }
    }
}
