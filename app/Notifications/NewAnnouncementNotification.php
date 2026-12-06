<?php

namespace App\Notifications;

use App\Mail\NewAnnouncementMail;
use App\Models\Post;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Notifications\Notification;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Str;

class NewAnnouncementNotification extends Notification implements ShouldQueue
{
    use Queueable, SerializesModels;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        public Post $post,
    ) {
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): Mailable
    {
        return (new NewAnnouncementMail($this->post, $notifiable->name ?? 'Mahasiswa'))
            ->to($notifiable->email);
    }

    /**
     * Get the array representation of the notification untuk disimpan di tabel notifications.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'post_id' => $this->post->id,
            'title' => $this->post->title,
            'slug' => $this->post->slug,
            'category_name' => $this->post->Category?->name ?? 'Akademik',
            'excerpt' => Str::limit(strip_tags($this->post->content), 120),
            'has_attachment' => $this->post->attachment_path !== null,
            'url' => route('posts.public.show', $this->post->slug),
        ];
    }
}
