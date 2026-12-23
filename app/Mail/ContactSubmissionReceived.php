<?php

namespace App\Mail;

use App\Models\ContactSubmission;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/** Sent to site.contact_recipient for every contact form submission. Queued; runs after the row is committed. */
class ContactSubmissionReceived extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public int $tries = 3;

    public array $backoff = [60, 300];

    public function __construct(public ContactSubmission $submission)
    {
        $this->afterCommit();
    }

    public function envelope(): Envelope
    {
        $who = $this->submission->full_name ?: $this->submission->email;

        return new Envelope(
            replyTo: [new Address($this->submission->email, $this->submission->full_name ?: null)],
            subject: "New enquiry: {$this->submission->service} from {$who}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'mail.contact-submission',
            text: 'mail.contact-submission-text',
        );
    }
}
