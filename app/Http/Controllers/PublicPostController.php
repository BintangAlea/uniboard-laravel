<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PublicPostController extends Controller
{
    /**
     * Beranda dan direktori pengumuman terbit, dengan pencarian, filter kategori, dan pagination.
     */
    public function index(Request $request): View
    {
        $pref = $this->bacaPreferensi($request);
        $categorySlug = $this->simpanKategoriTerakhir($request, $pref);

        $categories = Category::withCount([
            'Posts' => function ($query): void {
                $query->where('is_published', true);
            },
        ])->orderBy('name')->get();

        $activeCategory = $categorySlug !== ''
            ? $categories->firstWhere('slug', $categorySlug)
            : null;

        if ($categorySlug !== '' && $activeCategory === null) {
            $categorySlug = '';
        }

        $keyword = trim((string) $request->query('q', ''));

        $headline = Post::with(['Category', 'Author'])
            ->where('is_published', true)
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->first();

        $posts = Post::with(['Category', 'Author'])
            ->where('is_published', true)
            ->when($keyword !== '', function ($query) use ($keyword): void {
                $query->where(function ($sub) use ($keyword): void {
                    $sub->where('title', 'like', '%'.$keyword.'%')
                        ->orWhere('content', 'like', '%'.$keyword.'%');
                });
            })
            ->when($activeCategory !== null, function ($query) use ($activeCategory): void {
                $query->where('category_id', $activeCategory->id);
            })
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate($pref['per_page'])
            ->withQueryString();

        $totalPublished = Post::where('is_published', true)->count();
        $showHero = $request->routeIs('home');

        return view('public.home', compact(
            'posts',
            'categories',
            'headline',
            'activeCategory',
            'categorySlug',
            'keyword',
            'totalPublished',
            'showHero',
            'pref',
        ));
    }

    /**
     * Daftar pengumuman terbit pada satu kategori, sekaligus menyimpan cookie kategori terakhir.
     */
    public function byCategory(Request $request, string $slug): View
    {
        $request->merge(['category' => $slug]);

        return $this->index($request);
    }

    /**
     * Halaman baca detail berita. Ukuran huruf mengikuti cookie preferensi di layout.
     */
    public function show(Request $request, string $slug): View
    {
        $post = Post::with(['Category', 'Author'])
            ->where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        if ($post->Category !== null) {
            $pref = $this->bacaPreferensi($request);
            $pref['category'] = $post->Category->slug;
            Session::put('uniboard_pref', $pref);
            Cookie::queue(cookie('uniboard_kategori', $post->Category->slug, 60 * 24 * 30));
            Cookie::queue(cookie('uniboard_pref', json_encode($pref), 60 * 24 * 30));
        }

        $relatedPosts = Post::with('Category')
            ->where('is_published', true)
            ->where('id', '!=', $post->id)
            ->when($post->category_id, function ($query) use ($post): void {
                $query->where('category_id', $post->category_id);
            })
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        return view('public.show', compact('post', 'relatedPosts'));
    }

    /**
     * Mengunduh berkas resmi dari disk local (private) lewat controller.
     */
    public function downloadAttachment(string $slug): StreamedResponse
    {
        $post = Post::where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        if ($post->attachment_path === null || ! Storage::disk('local')->exists($post->attachment_path)) {
            abort(404);
        }

        $namaBerkas = $post->attachment_name ?? basename($post->attachment_path);

        return Storage::disk('local')->download($post->attachment_path, $namaBerkas);
    }

    /**
     * Menyimpan preferensi ukuran huruf dan kategori terakhir ke Cookie serta Session.
     */
    public function savePreference(Request $request): RedirectResponse
    {
        $request->validate([
            'font_size' => 'nullable|in:normal,besar',
            'category' => 'nullable|string|max:120',
            'per_page' => 'nullable|in:6,9,12',
        ], [
            'font_size.in' => 'Isian :attribute hanya boleh normal atau besar.',
        ], [
            'font_size' => 'Ukuran Huruf',
            'category' => 'Kategori',
        ]);

        $pref = $this->bacaPreferensi($request);

        if ($request->filled('font_size')) {
            $pref['font_size'] = $request->font_size;
        }

        if ($request->filled('per_page')) {
            $pref['per_page'] = (int) $request->per_page;
        }

        if (! in_array($pref['font_size'] ?? 'normal', ['normal', 'besar'], true)) {
            $pref['font_size'] = 'normal';
        }

        if (! in_array($pref['per_page'] ?? 9, [6, 9, 12], true)) {
            $pref['per_page'] = 9;
        }

        if ($request->has('category')) {
            $kategori = (string) $request->category;
            $pref['category'] = $kategori === 'semua' ? '' : $kategori;
        }

        Session::put('uniboard_pref', $pref);

        return redirect()->back()
            ->withCookie(cookie('uniboard_pref', json_encode($pref), 60 * 24 * 30))
            ->withCookie(cookie('uniboard_font_size', $pref['font_size'], 60 * 24 * 30))
            ->withCookie(cookie('uniboard_kategori', (string) ($pref['category'] ?? ''), 60 * 24 * 30))
            ->withCookie(cookie('uniboard_per_page', (string) $pref['per_page'], 60 * 24 * 30))
            ->with('pesan', 'Preferensi bacaan berhasil disimpan.');
    }

    /**
     * Membaca preferensi dari cookie JSON (dan session sebagai cadangan), mengikuti pola materi kelas.
     *
     * @return array{font_size: string, category: string, per_page: int}
     */
    private function bacaPreferensi(Request $request): array
    {
        $dariCookie = [];
        $hasilcookie = $request->cookie('uniboard_pref');

        if (is_string($hasilcookie) && $hasilcookie !== '') {
            $decoded = json_decode($hasilcookie, true);
            if (is_array($decoded)) {
                $dariCookie = $decoded;
            }
        }

        $dariSession = Session::get('uniboard_pref', []);
        if (! is_array($dariSession)) {
            $dariSession = [];
        }

        $pref = array_merge([
            'font_size' => (string) $request->cookie('uniboard_font_size', 'normal'),
            'category' => (string) $request->cookie('uniboard_kategori', ''),
            'per_page' => (int) $request->cookie('uniboard_per_page', 9),
        ], $dariSession, $dariCookie);

        $pref['font_size'] = ($pref['font_size'] ?? 'normal') === 'besar' ? 'besar' : 'normal';
        $pref['category'] = (string) ($pref['category'] ?? '');
        $pref['per_page'] = in_array((int) ($pref['per_page'] ?? 9), [6, 9, 12], true)
            ? (int) $pref['per_page']
            : 9;

        return $pref;
    }

    /**
     * Menentukan slug kategori aktif dan menyimpannya ke cookie bila pengguna baru memfilter.
     *
     * @param  array{font_size: string, category: string, per_page: int}  $pref
     */
    private function simpanKategoriTerakhir(Request $request, array $pref): string
    {
        if ($request->exists('category')) {
            $categorySlug = (string) $request->query('category', '');
            if ($categorySlug === 'semua') {
                $categorySlug = '';
            }

            $pref['category'] = $categorySlug;
            Session::put('uniboard_pref', $pref);
            Cookie::queue(cookie('uniboard_kategori', $categorySlug, 60 * 24 * 30));
            Cookie::queue(cookie('uniboard_pref', json_encode($pref), 60 * 24 * 30));

            return $categorySlug;
        }

        $tersimpan = (string) $request->cookie('uniboard_kategori', $pref['category'] ?? '');

        return $tersimpan === 'semua' ? '' : $tersimpan;
    }
}
