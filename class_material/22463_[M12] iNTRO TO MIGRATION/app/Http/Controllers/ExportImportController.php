<?php
// composer require maatwebsite/excel
// composer require barryvdh/laravel-dompdf


namespace App\Http\Controllers;

use App\Exports\BooksExport;
use App\Exports\BooksSheetExport;
use App\Imports\BooksImport;
use App\Models\Book;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ExportImportController extends Controller
{
    public function index(Request $request)
    {
        return view('exportimport.index');
    }
    public function exportExcel(Request $request)
    {
        // fitur export excel
        return Excel::download(new BooksExport, "daftar-buku-" . now()->format('Ymd-His') . ".xlsx");
    }
    public function importExcel(Request $request)
    {
        // untuk mmasukkan data ke database dari excel

        $request->validate([
            'excel' => ['required', 'file', 'mimes:xlsx', 'extensions:xlsx', 'max:2048']
        ]);

        try {
            $import = new BooksImport;
            Excel::import($import, $request->file('excel'));

            if ($import->count === 0) {
                dd("gagal import");
            }
        } catch (\Throwable $th) {
            dd("gagal import");
        }

        return redirect()->back();
    }

    public function templateExcel(Request $request)
    {
        //  untuk download template
        return Excel::download(new BooksSheetExport('Import Buku', null, true), "template.xlsx");
    }
    public function exportPdf(Request $request)
    {
        $books = Book::with('Genre')->orderBy("id")->get();
        // hati-hati nama view kita exportimport.pdf.blade.php jadi pada saat loadview, tinggal nulis namanya exportimport.pdf
        $printedAt = now();
        $logoPath = public_path('img/logo.jpg');
        $logo = is_file($logoPath) ? 'data:image/jpg;base64,' . base64_encode(file_get_contents($logoPath)) : null;

        $pdf = Pdf::loadView('exportimport.pdf', compact('books', 'printedAt', 'logo'))->setPaper('a4', 'landscape');

        // SEBELUM DI DOWNLOAD KITA RENDER DULU PDF
        $pdf->render();
        $canvas = $pdf->getDomPDF()->getCanvas();
        $font = $pdf->getDomPDF()->getFontMetrics()->getFont('Helvetica');
        $canvas->page_text(36, $canvas->get_height() - 28, 'Daftar Buku FPW Laravel', $font, 9);
        $canvas->page_text($canvas->get_width() - 120, $canvas->get_height() - 28, 'Halaman {PAGE_NUM} dari {PAGE_COUNT}', $font, 9);

        // supaya nama file pdf kita bentuknya daftar-buku-20261119-140634.pdf
        return $pdf->download('daftar-buku-' . $printedAt->format('Ymd-His') . '.pdf');
    }
}
