<?php

namespace App\Imports;

use App\Models\Book;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Override;

class BooksImport implements ToModel, WithHeadingRow, SkipsEmptyRows, WithBatchInserts, WithChunkReading
{
    #[Override]
    public function chunkSize(): int
    {
        //  pada saat membaca excelnya
        return 200;
    }

    #[Override]
    public function batchSize(): int
    {
        // pada saat insert ke database
        return 200;
    }

    public int $count = 0;

    #[Override]
    public function model(array $row): Book
    {
        $this->count++;
        // otomatis melakukan for untuk semua row yang ketemu di dalam excel
        // implements WithHeadingRow, supaya baca datanya bukan $row[0], $row[1], tapi pakai seperti dibawah ini
        return new Book([
            'title' => $row['title'],
            'price' => $row['price'],
            'genre_id' => $row['genre_id'],
            'author' => $row['author'],
            'tahun' => $row['tahun'],
        ]);
    }
}
