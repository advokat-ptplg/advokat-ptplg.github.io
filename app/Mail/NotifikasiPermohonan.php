<?php

namespace App\Mail;

use App\Models\Permohonan;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NotifikasiPermohonan extends Mailable
{
    use Queueable, SerializesModels;

    // Menentukan tipe data properti agar tidak error di terminal
    public Permohonan $permohonan;
    public string $noSuratAsli;

    /**
     * Create a new message instance.
     */
    // Constructor ini wajib ada untuk menangkap data dari Controller
    public function __construct(Permohonan $permohonan, string $noSuratAsli)
    {
        $this->permohonan = $permohonan;
        $this->noSuratAsli = $noSuratAsli;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Notifikasi Pendaftaran Permohonan Penyumpahan Advokat',
        );
    }

    /**
     * Get the message content definition (Mengarah ke tampilan Blade).
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.notifikasi_pendaftaran', 
        );
    }

    /**
     * Get the attachments for the message.
     */
    public function attachments(): array
    {
        return [];
    }
}