<?php

namespace App\Http\Controllers;

use App\Mail\BeritaMail;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class SuratController extends Controller
{
    public function preview()
    {
        $daftarBuku = Book::limit(10)->get();
        return new BeritaMail($daftarBuku);
    }

    public function kirim()
    {
        $daftarBuku = Book::limit(10)->get();
        Mail::to('a@gmail.com')
            ->cc('b@gmail.com')
            ->bcc('c@gmail.com')
            ->send(new BeritaMail($daftarBuku));
    }
}
