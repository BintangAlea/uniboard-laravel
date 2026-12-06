<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use App\Notifications\NewAnnouncementNotification;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Notifications\SendQueuedNotifications;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Tests\TestCase;

class UniBoardFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        Storage::fake('local');
    }

    public function test_public_portal_and_preferences_render_and_persist(): void
    {
        $category = Category::factory()->create();
        Post::factory()->create([
            'category_id' => $category->id,
            'title' => 'Pengumuman Pengujian Portal',
            'slug' => 'pengumuman-pengujian-portal',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Pengumuman Pengujian Portal');

        $this->post(route('preferences.save'), [
            'font_size' => 'besar',
            'per_page' => '6',
            'category' => $category->slug,
        ])->assertRedirect()
            ->assertCookie('uniboard_per_page', '6');

        $this->assertSame(6, session('uniboard_pref.per_page'));
    }

    public function test_admin_and_student_access_are_separated_and_admin_views_render(): void
    {
        $admin = User::factory()->admin()->create();
        $student = User::factory()->mahasiswa()->create();

        $this->actingAs($admin);

        foreach ([
            '/admin',
            '/admin/categories',
            '/admin/posts',
            '/admin/posts/create',
            '/admin/posts/trash',
            '/admin/posts/datatable',
        ] as $path) {
            $this->get($path)->assertOk();
        }

        $this->actingAs($student)->get('/admin')->assertForbidden();
    }

    public function test_publishing_post_saves_public_and_private_files_and_queues_notifications(): void
    {
        Queue::fake();
        $admin = User::factory()->admin()->create();
        User::factory()->mahasiswa()->create();
        $category = Category::factory()->create();

        $this->actingAs($admin)->post(route('admin.posts.store'), [
            'title' => 'Pengumuman File dan Queue',
            'category_id' => $category->id,
            'content' => 'Isi pengumuman yang dapat dibaca mahasiswa.',
            'thumbnail' => UploadedFile::fake()->image('thumbnail.jpg'),
            'attachment' => UploadedFile::fake()->create('surat.pdf', 100, 'application/pdf'),
            'is_published' => '1',
        ])->assertRedirect(route('admin.posts.index'));

        $post = Post::where('title', 'Pengumuman File dan Queue')->firstOrFail();

        $this->assertStringStartsWith('posts/thumbnails/', $post->thumbnail_path);
        $this->assertStringStartsWith('announcements/attachments/', $post->attachment_path);
        $this->assertSame('surat.pdf', $post->attachment_name);
        Storage::disk('public')->assertExists($post->thumbnail_path);
        Storage::disk('local')->assertExists($post->attachment_path);
        Queue::assertPushed(SendQueuedNotifications::class);
    }

    public function test_updating_published_post_with_thumbnail_does_not_return_server_error_or_resend_notifications(): void
    {
        Queue::fake();
        $admin = User::factory()->admin()->create();
        User::factory()->mahasiswa()->create();
        $category = Category::factory()->create();
        $post = Post::factory()->create([
            'category_id' => $category->id,
            'user_id' => $admin->id,
            'is_published' => true,
        ]);

        $this->actingAs($admin)->put(route('admin.posts.update', $post->id), [
            'title' => 'Pengumuman yang diperbarui',
            'category_id' => $category->id,
            'content' => 'Isi pengumuman yang telah diperbarui.',
            'thumbnail' => UploadedFile::fake()->image('thumbnail.jpg'),
            'is_published' => '1',
        ])->assertRedirect(route('admin.posts.index'));

        $this->assertDatabaseHas('posts', [
            'id' => $post->id,
            'title' => 'Pengumuman yang diperbarui',
            'is_published' => true,
        ]);
        Storage::disk('public')->assertExists($post->fresh()->thumbnail_path);
        Queue::assertNothingPushed();
    }

    public function test_database_seeder_creates_valid_private_sample_pdfs(): void
    {
        $this->seed(DatabaseSeeder::class);

        $attachmentPaths = Post::whereNotNull('attachment_path')->pluck('attachment_path');

        $this->assertCount(2, $attachmentPaths);

        foreach ($attachmentPaths as $attachmentPath) {
            $pdfContent = Storage::disk('local')->get($attachmentPath);

            $this->assertStringStartsWith('%PDF-', $pdfContent);
            $this->assertStringContainsString('/Type /Catalog', $pdfContent);
            $this->assertStringContainsString('startxref', $pdfContent);
        }
    }

    public function test_private_attachment_download_and_soft_delete_restore_force_delete_lifecycle(): void
    {
        $admin = User::factory()->admin()->create();
        $category = Category::factory()->create();
        $post = Post::factory()->create([
            'category_id' => $category->id,
            'user_id' => $admin->id,
            'attachment_path' => 'announcements/attachments/surat.pdf',
            'attachment_name' => 'Surat Resmi.pdf',
        ]);
        Storage::disk('local')->put($post->attachment_path, '%PDF-1.4 test');

        $this->get(route('posts.public.download', $post->slug))
            ->assertOk()
            ->assertDownload('Surat Resmi.pdf');

        $this->actingAs($admin)
            ->delete(route('admin.posts.destroy', $post->id))
            ->assertRedirect(route('admin.posts.index'));
        $this->assertSoftDeleted('posts', ['id' => $post->id]);

        $this->post(route('admin.posts.restore', $post->id))
            ->assertRedirect(route('admin.posts.trash'));
        $this->assertNotSoftDeleted('posts', ['id' => $post->id]);

        $this->delete(route('admin.posts.destroy', $post->id));
        $this->delete(route('admin.posts.forceDelete', $post->id))
            ->assertRedirect(route('admin.posts.trash'));

        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
        Storage::disk('local')->assertMissing($post->attachment_path);
    }

    public function test_student_registration_and_owned_notifications_work(): void
    {
        $this->post(route('register.process'), [
            'name' => 'Mahasiswa Penguji',
            'email' => 'uji@example.ac.id',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('home'));

        $student = User::where('email', 'uji@example.ac.id')->firstOrFail();
        $this->assertSame('mahasiswa', $student->role);
        $this->assertAuthenticatedAs($student);

        $category = Category::factory()->create();
        $post = Post::factory()->create(['category_id' => $category->id]);
        $student->notifyNow(new NewAnnouncementNotification($post), ['database']);

        $this->get(route('notifications.index'))->assertOk()->assertSee($post->title);
        $notification = $student->notifications()->firstOrFail();

        $this->post(route('notifications.read', $notification->id))
            ->assertRedirect(route('notifications.index'));
        $this->assertNotNull($notification->fresh()->read_at);
    }

    public function test_excel_import_exports_pdf_and_datatable_work_for_admin(): void
    {
        $admin = User::factory()->admin()->create();
        $category = Category::factory()->create(['slug' => 'akademik']);
        Post::factory()->create([
            'category_id' => $category->id,
            'user_id' => $admin->id,
            'title' => 'Pengumuman Export Test',
        ]);

        $this->actingAs($admin);

        $this->get(route('admin.posts.export.excel'))->assertOk();
        $this->get(route('admin.posts.export.pdf'))->assertOk();
        $this->get(route('admin.posts.datatable.data'))
            ->assertOk()
            ->assertJsonPath('data.0.title', 'Pengumuman Export Test');

        $temporaryPath = tempnam(sys_get_temp_dir(), 'uniboard-import-');
        $spreadsheet = new Spreadsheet;
        $spreadsheet->getActiveSheet()->fromArray([
            ['title', 'category_slug', 'content'],
            ['Hasil Import', 'akademik', 'Pengumuman hasil import.'],
        ]);
        (new Xlsx($spreadsheet))->save($temporaryPath);

        try {
            $this->post(route('admin.posts.import'), [
                'excel' => new UploadedFile(
                    $temporaryPath,
                    'pengumuman.xlsx',
                    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                    null,
                    true,
                ),
            ])->assertRedirect(route('admin.posts.index'));
        } finally {
            unlink($temporaryPath);
            $spreadsheet->disconnectWorksheets();
        }

        $this->assertDatabaseHas('posts', [
            'title' => 'Hasil Import',
            'is_published' => false,
            'user_id' => $admin->id,
        ]);
    }
}
