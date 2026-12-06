<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::factory()->admin()->create([
            'name' => 'Admin Biro Akademik',
            'email' => 'admin@uniboard.ac.id',
        ]);

        User::factory()->mahasiswa()->create([
            'name' => 'Bintang Pratama',
            'email' => 'mahasiswa@uniboard.ac.id',
        ]);

        User::factory()->mahasiswa()->create([
            'name' => 'Siti Rahmawati',
            'email' => 'siti.mahasiswa@uniboard.ac.id',
        ]);

        $categoriesData = [
            [
                'name' => 'Akademik',
                'slug' => 'akademik',
                'description' => 'Informasi perkuliahan, pengisian KRS, kalender akademik, dan peraturan studi.',
            ],
            [
                'name' => 'Beasiswa',
                'slug' => 'beasiswa',
                'description' => 'Peluang beasiswa internal kampus, pemerintah, dan mitra industri.',
            ],
            [
                'name' => 'Kemahasiswaan',
                'slug' => 'kemahasiswaan',
                'description' => 'Agenda organisasi mahasiswa, lomba PKM, seminar, dan kegiatan kampus.',
            ],
            [
                'name' => 'Jadwal & Ujian',
                'slug' => 'jadwal-ujian',
                'description' => 'Jadwal UTS, UAS, sidang tugas akhir, yudisium, dan wisuda.',
            ],
        ];

        $categories = collect($categoriesData)->map(
            fn (array $item): Category => Category::create($item)
        );

        // Buat PDF contoh yang valid di storage privat agar fitur unduh langsung dapat diuji.
        $createSamplePdf = static fn (string $title): string => Pdf::loadHTML(
            '<!DOCTYPE html><html><head><meta charset="UTF-8"></head><body><h1>'.e($title).'</h1><p>Dokumen contoh lampiran UniBoard.</p></body></html>'
        )->setPaper('a4')->output();
        $samplePdf1 = 'announcements/attachments/'.Str::random(8).'.pdf';
        $samplePdf2 = 'announcements/attachments/'.Str::random(8).'.pdf';
        Storage::disk('local')->put($samplePdf1, $createSamplePdf('Surat Edaran Pengisian KRS Semester Genap'));
        Storage::disk('local')->put($samplePdf2, $createSamplePdf('Panduan Beasiswa Unggulan Akademik'));

        $presetAnnouncements = [
            [
                'category_id' => $categories[0]->id,
                'title' => 'Edaran Resmi Pengisian KRS & Perwalian Semester Genap 2026/2027',
                'slug' => 'edaran-resmi-pengisian-krs-perwalian-semester-genap',
                'content' => "Diberitahukan kepada seluruh mahasiswa aktif bahwa masa pengisian Kartu Rencana Studi (KRS) dan perwalian bersama dosen wali dilaksanakan mulai tanggal 10 hingga 21 Desember 2026.\n\nPastikan seluruh tagihan administrasi telah diselesaikan sebelum mengakses portal KRS. Konsultasikan pengambilan mata kuliah prasyarat dengan dosen wali masing-masing agar tidak terjadi bentrok jadwal.\n\nSurat Edaran resmi beserta panduan tata cara pengisian KRS dapat diunduh melalui lampiran berkas resmi di bawah pengumuman ini.",
                'attachment_path' => $samplePdf1,
                'attachment_name' => 'SE-BAAK-Pengisian-KRS-Genap-2026.pdf',
                'is_published' => true,
                'published_at' => now()->subHours(3),
            ],
            [
                'category_id' => $categories[1]->id,
                'title' => 'Pembukaan Beasiswa Unggulan Akademik & Bantuan UKT Periode 2027',
                'slug' => 'pembukaan-beasiswa-unggulan-akademik-periode-2027',
                'content' => "Universitas membuka pendaftaran Program Beasiswa Unggulan Akademik dan Bantuan UKT bagi mahasiswa aktif minimal semester 3 dengan IPK minimal 3.50.\n\nBerkas persyaratan meliputi transkrip nilai sementara, surat rekomendasi dosen wali, dan surat pernyataan tidak sedang menerima beasiswa lain. Pengajuan dilakukan secara daring paling lambat 30 Desember 2026.\n\nSilakan unduh formulir dan petunjuk teknis resmi pada bagian lampiran di halaman ini.",
                'attachment_path' => $samplePdf2,
                'attachment_name' => 'Panduan-Beasiswa-Unggulan-2027.pdf',
                'is_published' => true,
                'published_at' => now()->subDay(),
            ],
            [
                'category_id' => $categories[3]->id,
                'title' => 'Jadwal Resmi Ujian Akhir Semester (UAS) Ganjil 2026/2027',
                'slug' => 'jadwal-resmi-uas-ganjil-2026-2027',
                'content' => "Pelaksanaan Ujian Akhir Semester (UAS) Ganjil Tahun Akademik 2026/2027 akan berlangsung secara luring mulai tanggal 4 hingga 16 Januari 2027.\n\nMahasiswa wajib membawa Kartu Peserta Ujian yang telah dicetak dan ditandatangani, serta hadir di ruang ujian minimal 15 menit sebelum ujian dimulai.",
                'attachment_path' => null,
                'attachment_name' => null,
                'is_published' => true,
                'published_at' => now()->subDays(2),
            ],
        ];

        foreach ($presetAnnouncements as $preset) {
            Post::factory()->create(array_merge($preset, [
                'user_id' => $admin->id,
            ]));
        }

        // 4 berita terbit tambahan via PostFactory
        foreach (range(1, 4) as $index) {
            Post::factory()->create([
                'category_id' => $categories[$index % $categories->count()]->id,
                'user_id' => $admin->id,
            ]);
        }

        // 1 berita draft via PostFactory
        Post::factory()->draft()->create([
            'category_id' => $categories[0]->id,
            'user_id' => $admin->id,
            'title' => '[Draft] Rencana Penyesuaian Kalender Akademik Semester Pendek',
            'slug' => 'draft-rencana-kalender-akademik-semester-pendek',
        ]);

        // 2 berita yang di-soft-delete agar fitur Tong Sampah (Trash) langsung dapat diuji
        foreach (range(1, 2) as $trashIndex) {
            $trashedPost = Post::factory()->create([
                'category_id' => $categories[$trashIndex % $categories->count()]->id,
                'user_id' => $admin->id,
                'title' => 'Arsip Pengumuman Lama Semester Lalu #'.$trashIndex,
                'slug' => 'arsip-pengumuman-lama-'.$trashIndex,
            ]);
            $trashedPost->delete();
        }
    }
}
