<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $topics = [
            'Pengumuman Pengisian KRS Semester Genap Tahun Akademik 2026/2027',
            'Pembukaan Pendaftaran Beasiswa Prestasi Akademik & KIP Kuliah',
            'Jadwal Pelaksanaan Ujian Akhir Semester (UAS) Program Sarjana',
            'Pedoman Pengajuan Proposal Skripsi dan Tugas Akhir Mahasiswa',
            'Rekrutmen Asisten Laboratorium dan Asisten Dosen Semester Baru',
            'Edaran Resmi Libur Nasional dan Penyesuaian Jam Layanan BAAK',
            'Sosialisasi Program Pertukaran Mahasiswa Merdeka Batch Terbaru',
            'Pengumuman Batas Akhir Pembayaran SPP dan Registrasi Ulang',
            'Pendaftaran Pekan Kreativitas Mahasiswa (PKM) Tingkat Universitas',
            'Jadwal Yudisium dan Pendaftaran Wisuda Periode Semester Ganjil',
        ];

        $title = fake()->randomElement($topics) . ' #' . fake()->unique()->numberBetween(1, 999);
        $paragraphs = [
            'Kepada seluruh mahasiswa aktif di lingkungan universitas, diberitahukan dengan hormat bahwa Biro Administrasi Akademik dan Kemahasiswaan telah menetapkan ketentuan terbaru terkait pelaksanaan kegiatan akademik pada semester berjalan.',
            'Seluruh mahasiswa diharapkan memperhatikan tenggat waktu yang telah ditentukan pada kalender akademik serta memastikan seluruh persyaratan administrasi telah dilengkapi melalui portal akademik masing-masing sebelum batas akhir pengajuan.',
            'Apabila terdapat kendala teknis atau pertanyaan lebih lanjut mengenai prosedur pelaksanaan, mahasiswa dapat menghubungi bagian layanan akademik fakultas atau mengunduh dokumen surat edaran resmi yang terlampir pada pengumuman ini.',
        ];

        return [
            'category_id' => Category::factory(),
            'user_id' => User::factory()->admin(),
            'title' => $title,
            'slug' => Str::slug($title) . '-' . Str::lower(Str::random(5)),
            'content' => implode("\n\n", $paragraphs),
            'thumbnail_path' => null,
            'attachment_path' => null,
            'attachment_original_name' => null,
            'is_published' => true,
            'published_at' => now()->subDays(fake()->numberBetween(0, 14)),
        ];
    }

    /**
     * State untuk berita yang masih berstatus draft.
     */
    public function draft(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_published' => false,
            'published_at' => null,
        ]);
    }
}
