<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengumuman Baru UniBoard</title>
</head>

<body style="margin: 0; padding: 24px; background-color: #f1f5f9; font-family: Arial, Helvetica, sans-serif; color: #0f172a;">
    <table width="100%" cellpadding="0" cellspacing="0" border="0" style="max-width: 620px; margin: 0 auto; background-color: #ffffff; border-radius: 12px; overflow: hidden; border: 1px solid #e2e8f0;">
        <tr>
            <td style="background-color: #0b2347; padding: 24px 28px; color: #ffffff;">
                <div style="font-size: 12px; letter-spacing: 1px; text-transform: uppercase; color: #93c5fd; font-weight: bold;">
                    UniBoard – Pusat Informasi Kampus
                </div>
                <h1 style="margin: 8px 0 0; font-size: 20px; line-height: 1.4; color: #ffffff;">
                    Pengumuman Akademik Baru
                </h1>
            </td>
        </tr>
        <tr>
            <td style="padding: 28px;">
                <p style="margin: 0 0 14px; font-size: 15px;">
                    Halo <strong>{{ $recipientName }}</strong>,
                </p>
                <p style="margin: 0 0 18px; font-size: 14px; color: #475569; line-height: 1.6;">
                    Terdapat pengumuman terbaru pada kategori <strong>{{ $post->Category?->name ?? 'Umum' }}</strong> di portal UniBoard:
                </p>

                <div style="background-color: #f8fafc; border-left: 4px solid #1d4ed8; padding: 16px 18px; border-radius: 6px; margin-bottom: 20px;">
                    <h2 style="margin: 0 0 8px; font-size: 17px; color: #0f172a;">
                        {{ $post->title }}
                    </h2>
                    <p style="margin: 0; font-size: 14px; color: #475569; line-height: 1.6;">
                        {{ \Illuminate\Support\Str::limit(strip_tags($post->content), 220) }}
                    </p>
                </div>

                @if ($post->attachment_path)
                    <p style="margin: 0 0 20px; font-size: 13px; color: #0f766e; background-color: #f0fdfa; padding: 10px 14px; border-radius: 6px;">
                        <strong>Lampiran Resmi Tersedia:</strong> {{ $post->attachment_original_name }} (unduh melalui halaman pengumuman).
                    </p>
                @endif

                <a href="{{ $articleUrl }}"
                    style="display: inline-block; background-color: #0b2347; color: #ffffff; text-decoration: none; padding: 12px 22px; border-radius: 8px; font-size: 14px; font-weight: bold;">
                    Baca Pengumuman Selengkapnya
                </a>
            </td>
        </tr>
        <tr>
            <td style="background-color: #f8fafc; padding: 16px 28px; font-size: 12px; color: #64748b; border-top: 1px solid #e2e8f0;">
                Email ini dikirim otomatis oleh sistem UniBoard melalui Queue Worker.
            </td>
        </tr>
    </table>
</body>

</html>
