<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NoteboxWithdrawnMail extends Mailable
{
    use Queueable, SerializesModels;

    public array $body;

    public function __construct(array $body)
    {
        $this->body = $body;
    }

    public function build()
    {
        return $this->subject('Notebox Removed - Member ID: ' . ($this->body['escort_member_id'] ?? ''))
            ->view('emails.admin.notebox-withdrawn-email')
            ->with('body', $this->body);
    }
}