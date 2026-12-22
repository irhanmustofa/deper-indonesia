<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ValidationProduct extends Mailable
{
    use Queueable, SerializesModels;
    public $data;
    public $pdfPath;

    /**
     * Create a new message instance.
     */
    public function __construct($data, $pdfPath = null)
    {
        $this->data = $data;
        $this->pdfPath = $pdfPath;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Validasi Produk',
        );
    }

    /**
     * Build the message.
     */
    public function build()
    {
        $mail = $this->subject('Validasi Produk')
            ->view('mail.validate-mail');

        if ($this->pdfPath) {
            $mail->attach($this->pdfPath);
        }

        return $mail;
    }
}