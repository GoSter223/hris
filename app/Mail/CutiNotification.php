<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\Cuti;

class CutiNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $cuti;
    public $type; // 'created', 'approved', 'rejected'
    public $level; // 1 or 2 for approval level

    /**
     * Create a new message instance.
     */
    public function __construct(Cuti $cuti, $type, $level = null)
    {
        $this->cuti = $cuti;
        $this->type = $type;
        $this->level = $level;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $subject = match($this->type) {
            'created' => 'Pengajuan Cuti Baru - ' . $this->cuti->pegawai->nama,
            'approved' => 'Pengajuan Cuti Disetujui - ' . $this->cuti->pegawai->nama,
            'rejected' => 'Pengajuan Cuti Ditolak - ' . $this->cuti->pegawai->nama,
            default => 'Notifikasi Cuti'
        };

        return new Envelope(
            subject: $subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.cuti-notification',
            with: [
                'cuti' => $this->cuti,
                'type' => $this->type,
                'level' => $this->level,
            ]
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
