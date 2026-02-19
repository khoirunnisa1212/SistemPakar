<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class HasilMail extends Mailable
{
    use Queueable, SerializesModels;

    public $kategori;

    /**
     * Create a new message instance.
     */
    public function __construct($kategori)
    {
        $this->kategori = $kategori;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this
            ->subject('Hasil Kelayakan Bantuan Sosial')
            ->view('emails.hasil');
    }
}
