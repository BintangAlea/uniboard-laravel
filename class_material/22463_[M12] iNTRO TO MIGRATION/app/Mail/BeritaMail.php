<?php

namespace App\Mail;

use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BeritaMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    protected $daftarBuku;
    public function __construct($daftarBuku)
    {
        $this->daftarBuku = $daftarBuku;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Kuliah Laravel',
            replyTo: [
                new Address('reply-to@gmail.com', 'Tukang Reply')
            ]
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'surat.berita',
            with: [
                'daftarBuku' => $this->daftarBuku,
                'tanggal' => Carbon::now()->format('d F Y H:i') // 05 November 2026 15:06
            ]
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        return [
            Attachment::fromPath(public_path('img/logo.jpg'))
                ->as("ownerkami.jpg")
                ->withMime("image/jpg")
        ];
    }
}
