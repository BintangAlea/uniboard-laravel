<?php

namespace App\Exports;

use App\Models\Genre;
use Maatwebsite\Excel\Concerns\Export;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Override;

class BooksExport implements Export, WithMultipleSheets
{
    #[Override]
    public function sheets(): array
    {
        $sheets = [new BooksSheetExport("Semua Buku")];
        $genre = Genre::all();

        foreach ($genre as $g) {
            $sheets[] = new BooksSheetExport($g->genre_nama, $g->genre_id);
        }

        return $sheets;
    }
}
