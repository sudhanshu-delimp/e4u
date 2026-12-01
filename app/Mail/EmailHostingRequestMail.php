<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class EmailHostingRequestMail extends Mailable
{
  use Queueable, SerializesModels;

  /**
   * Create a new message instance.
   *
   * @return void
   */
  protected array $data;
  protected $invoicePdf;

  public function __construct(array $data, string $invoicePdf)
  {
    $this->data = $data;
    $this->invoicePdf = $invoicePdf;
  }

  /**
   * Build the message.
   *
   * @return $this
   */
  // public function build()
  // {
  //   return $this->subject("Email Account Request – Member ID: {$this->data['member_id']}")
  //     ->view('emails.escort.email_hosting_request_escort')
  //     ->with(['data' => $this->data])->attachData(
  //       $this->invoicePdf,
  //       'Email-Hosting-Invoice-' . ($this->mailData['ref'] ?? 'invoice') . '.pdf',
  //       [
  //         'mime' => 'application/pdf',
  //       ]
  //     );; // <-- Pass to view
  // }
  public function build()
  {
    return $this->subject("Email Account Request – Member ID: {$this->data['member_id']}")
      ->view('emails.escort.email_hosting_request_escort')
      ->with([
        'data' => $this->data
      ]);
  }
}
