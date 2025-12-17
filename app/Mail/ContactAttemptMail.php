<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ContactAttemptMail extends Mailable
{
    use Queueable, SerializesModels;

    public array $data;

    /**
     * Create a new message instance.
     */
    public function __construct(array $data)
    {
        $this->data = $data;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        $subject = 'Contact attempt - ' . ($this->data['name'] ?? 'unknown') . ' | Sentosa Lettings';

        $mailable = $this->subject($subject)
            ->view('emails.contact_attempt')
            ->with(['data' => $this->data]);

        // Use app's from address (DMARC-safe) and set Reply-To as submitter
        $fromAddress = config('mail.from.address');
        $fromName = config('mail.from.name');
        if (!empty($fromAddress)) {
            $mailable = $mailable->from($fromAddress, $fromName);
        }
        if (!empty($this->data['email'])) {
            $mailable = $mailable->replyTo($this->data['email'], $this->data['name'] ?? null);
        }

        return $mailable;
    }
}


