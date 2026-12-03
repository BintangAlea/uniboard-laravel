<?php

namespace App\Exports;

use App\Models\Book;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Override;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class BooksSheetExport implements FromQuery, WithTitle, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    public function __construct(private string $name, private ?string $genreId = null, private bool $template = false) {}

    public function query(): Builder
    {
        // tarikkan data Book + relasi dengan nama function Genre
        $query = Book::with("Genre")->orderBy("id");

        // kodingan ini KHUSUS untuk mencetak template dimana template itu harusnya datanya kosong
        if ($this->template) {
            // kalau ya kita lagi mode download template
            return $query->whereRaw('1 = 0');
        }

        // kalau ada data $genreId, maka kita filter berdasakran genre nya
        if ($this->genreId !== null) {
            $query->where('genre_id', $this->genreId);
        }

        return $query;
    }

    #[Override]
    public function title(): string
    {
        return $this->name;
    }

    #[Override]
    public function headings(): array
    {
        if ($this->template) {
            return ['title', 'price', 'genre_id', 'author', 'tahun'];
        } else {
            return ['id', 'title', 'price', 'genre_id', 'genre_nama', 'author', 'tahun'];
        }
    }

    #[Override]
    public function map(mixed $row): array
    {
        return [
            $row->id,
            $row->title,
            $row->price,
            $row->genre_id,
            $row->Genre->genre_nama,
            $row->author,
            $row->tahun
        ];
    }

    #[Override]
    public function styles(Worksheet $sheet): ?array
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF1E3A5F']],
            ]
        ];
    }
}
