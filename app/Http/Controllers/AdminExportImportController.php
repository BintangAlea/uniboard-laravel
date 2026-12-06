<?php

namespace App\Http\Controllers;

use App\Exports\PostsExport;
use App\Imports\PostsImport;
use App\Models\Post;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\Response;

class AdminExportImportController extends Controller
{
    public function exportExcel(): Response
    {
        return Excel::download(new PostsExport, 'uniboard-pengumuman-'.now()->format('Ymd-His').'.xlsx');
    }

    public function exportPdf(): Response
    {
        $posts = Post::with(['Category', 'Author'])->orderByDesc('published_at')->get();
        $printedAt = now();

        return Pdf::loadView('admin.posts.pdf', compact('posts', 'printedAt'))
            ->setPaper('a4', 'landscape')
            ->download('uniboard-pengumuman-'.$printedAt->format('Ymd-His').'.pdf');
    }

    public function downloadTemplate(): Response
    {
        return Excel::download(new PostsExport(template: true), 'template-import-pengumuman.xlsx');
    }

    public function import(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'excel' => ['required', 'file', 'mimes:xlsx', 'extensions:xlsx', 'max:2048'],
        ], [
            'excel.required' => 'Pilih file Excel yang akan diimpor.',
            'excel.mimes' => 'File impor harus berformat XLSX.',
            'excel.extensions' => 'Ekstensi file harus .xlsx.',
            'excel.max' => 'Ukuran file maksimal 2 MB.',
        ]);

        $user = getAuthUser();
        if ($user === false) {
            abort(403);
        }

        Excel::import(new PostsImport($user->id), $validated['excel']);

        return redirect()->route('admin.posts.index')
            ->with('pesan', 'Data berhasil diimpor sebagai draft. Periksa dan terbitkan setiap pengumuman dari daftar berita.');
    }

    public function dataTable(): View
    {
        return view('admin.posts.datatable', [
            'dataUrl' => route('admin.posts.datatable.data'),
            'editBaseUrl' => url('/admin/posts'),
        ]);
    }
}
