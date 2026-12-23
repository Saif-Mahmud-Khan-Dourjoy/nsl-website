<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Mail\ContactSubmissionReceived;
use App\Models\ContactSubmission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class ContactController extends Controller
{
    public const SUCCESS = 'Thanks! Your message is with our team. We will get back to you shortly.';

    public function __invoke(ContactRequest $request): RedirectResponse
    {
        $back = redirect()->to(route('home').'#contact');

        // Honeypot filled: answer like a success so bots learn nothing, but store and send nothing.
        if (filled($request->input('website'))) {
            Log::info('Contact form honeypot triggered.', ['ip' => $request->ip()]);

            return $back->with('contact_success', self::SUCCESS);
        }

        $submission = ContactSubmission::create($request->validated() + [
            'ip_address' => $request->ip(),
            'user_agent' => Str::limit((string) $request->userAgent(), 250, ''),
        ]);

        // Queued (QUEUE_CONNECTION=database): a queue worker sends it, retrying on SMTP failures.
        Mail::to(config('site.contact_recipient'))->queue(new ContactSubmissionReceived($submission));

        return $back->with('contact_success', self::SUCCESS);
    }
}
