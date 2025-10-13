<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NotifikasiEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $data;

    /**
     * Buat instance email baru.
     */
    public function __construct($data)
    {
        $this->data = $data;
    }

    /**
     * Bangun email.
     */
    public function build()
    {
        return $this->subject($this->data['subject'] ?? 'Notifikasi Email')
                    ->view('emails.kontak');
    }

}
