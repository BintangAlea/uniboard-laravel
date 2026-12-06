<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use App\Notifications\NewAnnouncementNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminPostController extends Controller
{
    /**
     * Menampilkan daftar berita/pengumuman aktif (terbit & draft) dengan filter.
     */
    public function index(Request $request): View
    {
        $posts = Post::with(['Category' => fn ($query) => $query->withTrashed(), 'Author'])
            ->when($request->filled('q'), function ($query) use ($request): void {
                $keyword = $request->q;
                $query->where(function ($sub) use ($keyword): void {
                    $sub->where('title', 'like', "%{$keyword}%")
                        ->orWhere('content', 'like', "%{$keyword}%");
                });
            })
            ->when($request->filled('category'), fn ($query) => $query->where('category_id', $request->category))
            ->when($request->status === 'published', fn ($query) => $query->where('is_published', true))
            ->when($request->status === 'draft', fn ($query) => $query->where('is_published', false))
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('admin.posts.index', compact('posts', 'categories'));
    }

    /**
     * Menampilkan form tambah berita baru.
     */
    public function create(): View
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.posts.create', compact('categories'));
    }

    /**
     * Menyimpan berita baru beserta upload thumbnail (public) & lampiran resmi (local/private).
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'category_id' => ['required', 'exists:categories,id'],
            'content' => ['required', 'string'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'attachment' => ['nullable', 'file', 'mimes:pdf,doc,docx,xls,xlsx', 'max:5120'],
        ], [
            'title.required' => 'Judul pengumuman wajib diisi.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'content.required' => 'Isi berita wajib diisi.',
            'thumbnail.image' => 'Thumbnail harus berupa file gambar.',
            'thumbnail.max' => 'Ukuran thumbnail maksimal 2 MB.',
            'attachment.mimes' => 'Berkas lampiran harus berformat PDF, DOC, DOCX, XLS, atau XLSX.',
            'attachment.max' => 'Ukuran berkas lampiran maksimal 5 MB.',
        ]);

        $thumbnailPath = null;
        if ($request->hasFile('thumbnail')) {
            $thumbFile = $request->file('thumbnail');
            $thumbName = Str::random(8).'.'.$thumbFile->getClientOriginalExtension();
            $thumbnailPath = $thumbFile->storeAs('posts/thumbnails', $thumbName, 'public');
        }

        $attachmentPath = null;
        $attachmentName = null;
        if ($request->hasFile('attachment')) {
            $attFile = $request->file('attachment');
            $attName = Str::random(8).'.'.$attFile->getClientOriginalExtension();
            $attachmentPath = $attFile->storeAs('announcements/attachments', $attName, 'local');
            $attachmentName = $attFile->getClientOriginalName();
        }

        $isPublished = $request->boolean('is_published');
        $author = getAuthUser();

        if ($author === false) {
            abort(403);
        }

        $post = Post::create([
            'category_id' => $request->category_id,
            'user_id' => $author->id,
            'title' => $request->title,
            'slug' => $this->generateUniqueSlug($request->title),
            'content' => $request->content,
            'thumbnail_path' => $thumbnailPath,
            'attachment_path' => $attachmentPath,
            'attachment_name' => $attachmentName,
            'is_published' => $isPublished,
            'published_at' => $isPublished ? now() : null,
        ]);

        $notifMessage = '';
        if ($isPublished) {
            $sentCount = $this->dispatchAnnouncementNotification($post);
            $notifMessage = " Notifikasi antrean dikirim ke {$sentCount} akun mahasiswa.";
        }

        return redirect()->route('admin.posts.index')
            ->with('pesan', 'Berita "'.$post->title.'" berhasil disimpan.'.$notifMessage);
    }

    /**
     * Menampilkan form edit berita.
     */
    public function edit(int $id): View
    {
        $post = Post::findOrFail($id);
        $categories = Category::orderBy('name')->get();

        return view('admin.posts.edit', compact('post', 'categories'));
    }

    /**
     * Memperbarui berita, file media/lampiran, dan opsional memicu notifikasi.
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        $post = Post::findOrFail($id);
        $wasPublished = $post->is_published;

        $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'category_id' => ['required', 'exists:categories,id'],
            'content' => ['required', 'string'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'attachment' => ['nullable', 'file', 'mimes:pdf,doc,docx,xls,xlsx', 'max:5120'],
        ], [
            'title.required' => 'Judul pengumuman wajib diisi.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'content.required' => 'Isi berita wajib diisi.',
            'thumbnail.image' => 'Thumbnail harus berupa file gambar.',
            'thumbnail.max' => 'Ukuran thumbnail maksimal 2 MB.',
            'attachment.mimes' => 'Berkas lampiran harus berformat PDF, DOC, DOCX, XLS, atau XLSX.',
            'attachment.max' => 'Ukuran berkas lampiran maksimal 5 MB.',
        ]);

        $previousThumbnailPath = $post->thumbnail_path;
        $thumbnailPath = $previousThumbnailPath;
        if ($request->boolean('remove_thumbnail')) {
            $thumbnailPath = null;
        }
        if ($request->hasFile('thumbnail')) {
            $thumbFile = $request->file('thumbnail');
            $thumbName = Str::random(8).'.'.$thumbFile->getClientOriginalExtension();
            $thumbnailPath = $thumbFile->storeAs('posts/thumbnails', $thumbName, 'public');
        }

        $previousAttachmentPath = $post->attachment_path;
        $attachmentPath = $previousAttachmentPath;
        $attachmentName = $post->attachment_name;
        if ($request->boolean('remove_attachment')) {
            $attachmentPath = null;
            $attachmentName = null;
        }
        if ($request->hasFile('attachment')) {
            $attFile = $request->file('attachment');
            $attName = Str::random(8).'.'.$attFile->getClientOriginalExtension();
            $attachmentPath = $attFile->storeAs('announcements/attachments', $attName, 'local');
            $attachmentName = $attFile->getClientOriginalName();
        }

        $isPublished = $request->boolean('is_published');
        $publishedAt = $post->published_at;
        if ($isPublished && $publishedAt === null) {
            $publishedAt = now();
        }

        $post->update([
            'category_id' => $request->category_id,
            'title' => $request->title,
            'slug' => $this->generateUniqueSlug($request->title, $post->id),
            'content' => $request->content,
            'thumbnail_path' => $thumbnailPath,
            'attachment_path' => $attachmentPath,
            'attachment_name' => $attachmentName,
            'is_published' => $isPublished,
            'published_at' => $publishedAt,
        ]);

        if ($previousThumbnailPath !== null && $previousThumbnailPath !== $thumbnailPath) {
            Storage::disk('public')->delete($previousThumbnailPath);
        }

        if ($previousAttachmentPath !== null && $previousAttachmentPath !== $attachmentPath) {
            Storage::disk('local')->delete($previousAttachmentPath);
        }

        $notifMessage = '';
        if ($isPublished && (! $wasPublished || $request->boolean('send_notification'))) {
            $sentCount = $this->dispatchAnnouncementNotification($post);
            $notifMessage = " Notifikasi antrean dikirim ke {$sentCount} akun mahasiswa.";
        }

        return redirect()->route('admin.posts.index')
            ->with('pesan', 'Berita "'.$post->title.'" berhasil diperbarui.'.$notifMessage);
    }

    /**
     * Memindahkan berita ke Tong Sampah (Soft Delete).
     */
    public function destroy(int $id): RedirectResponse
    {
        $post = Post::findOrFail($id);
        $title = $post->title;
        $post->delete();

        return redirect()->route('admin.posts.index')
            ->with('pesan', 'Berita "'.$title.'" dipindahkan ke Tong Sampah.');
    }

    /**
     * Menampilkan halaman khusus Tong Sampah / Arsip Terhapus (onlyTrashed).
     */
    public function trash(): View
    {
        $trashedPosts = Post::onlyTrashed()
            ->with(['Category' => fn ($query) => $query->withTrashed(), 'Author'])
            ->orderByDesc('deleted_at')
            ->paginate(10);

        return view('admin.posts.trash', compact('trashedPosts'));
    }

    /**
     * Memulihkan berita dari Tong Sampah.
     */
    public function restore(int $id): RedirectResponse
    {
        $post = Post::onlyTrashed()->findOrFail($id);
        $post->restore();

        return redirect()->route('admin.posts.trash')
            ->with('pesan', 'Berita "'.$post->title.'" berhasil dipulihkan.');
    }

    /**
     * Menghapus berita secara permanen beserta file thumbnail & lampiran privat di storage.
     */
    public function forceDelete(int $id): RedirectResponse
    {
        $post = Post::onlyTrashed()->findOrFail($id);
        $title = $post->title;

        if ($post->thumbnail_path !== null) {
            Storage::disk('public')->delete($post->thumbnail_path);
        }

        if ($post->attachment_path !== null) {
            Storage::disk('local')->delete($post->attachment_path);
        }

        $post->forceDelete();

        return redirect()->route('admin.posts.trash')
            ->with('pesan', 'Berita "'.$title.'" dan seluruh berkasnya dihapus permanen.');
    }

    /**
     * Memicu pengiriman notifikasi pengumuman secara manual ke antrean (Queue).
     */
    public function sendNotification(int $id): RedirectResponse
    {
        $post = Post::findOrFail($id);

        if (! $post->is_published) {
            return redirect()->back()
                ->with('error', 'Berita berstatus Draft tidak dapat dikirim sebagai notifikasi ke mahasiswa.');
        }

        $sentCount = $this->dispatchAnnouncementNotification($post);

        return redirect()->back()
            ->with('pesan', "Notifikasi untuk \"{$post->title}\" berhasil dimasukkan ke antrean untuk {$sentCount} mahasiswa.");
    }

    private function dispatchAnnouncementNotification(Post $post): int
    {
        $post->loadMissing('Category');
        $students = User::where('role', 'mahasiswa')->get();

        if ($students->isNotEmpty()) {
            Notification::send($students, new NewAnnouncementNotification($post));
        }

        return $students->count();
    }

    private function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($title);
        $slug = $baseSlug;
        $counter = 1;

        while (
            Post::withTrashed()
                ->where('slug', $slug)
                ->when($ignoreId !== null, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $baseSlug.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
