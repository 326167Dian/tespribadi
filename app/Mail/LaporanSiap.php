<?php

namespace App\Mail;

use App\Models\SesiTes;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class LaporanSiap extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public SesiTes $sesi) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Laporan lengkap '.$this->sesi->modul->nama.' sudah siap');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.laporan-siap');
    }
}
