<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Daftar Pengumuman UniBoard</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #172033; }
        h1 { font-size: 18px; margin-bottom: 4px; }
        .meta { color: #586174; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #cbd5e1; padding: 6px; vertical-align: top; }
        th { background: #e8eef7; text-align: left; }
    </style>
</head>
<body>
    <h1>Daftar Pengumuman UniBoard</h1>
    <p class="meta">Dicetak {{ $printedAt->format('d/m/Y H:i') }} · {{ $posts->count() }} pengumuman</p>
    <table>
        <thead><tr><th>Judul</th><th>Kategori</th><th>Penulis</th><th>Status</th><th>Tanggal terbit</th></tr></thead>
        <tbody>
            @forelse ($posts as $post)
                <tr>
                    <td>{{ $post->title }}</td>
                    <td>{{ $post->Category?->name ?? 'Tanpa kategori' }}</td>
                    <td>{{ $post->Author?->name ?? 'Tidak diketahui' }}</td>
                    <td>{{ $post->is_published ? 'Terbit' : 'Draft' }}</td>
                    <td>{{ $post->published_at?->format('d/m/Y H:i') ?? '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="5">Belum ada pengumuman.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
