<?php

namespace Tests\Feature;

use App\Http\Controllers\ContactController;
use App\Mail\ContactSubmissionReceived;
use App\Models\ContactSubmission;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Mail::fake();
        RateLimiter::clear('contact-min|127.0.0.1');
        RateLimiter::clear('contact-day|127.0.0.1');
    }

    private function valid(array $overrides = []): array
    {
        return array_merge([
            'full_name' => '  Rafi   Ahmed ',
            'phone' => '+880 1404-457867',
            'email' => 'Rafi@Example.com',
            'company_name' => 'Acme Ltd',
            'referral_source' => 'LinkedIn',
            'service' => 'Web Application Development',
            'project_details' => "We need a customer portal.\nAbout 8 weeks.",
        ], $overrides);
    }

    public function test_valid_submission_is_stored_and_mail_is_queued(): void
    {
        $this->post('/contact', $this->valid())
            ->assertRedirect(route('home').'#contact')
            ->assertSessionHas('contact_success', ContactController::SUCCESS)
            ->assertSessionHasNoErrors();

        $s = ContactSubmission::sole();
        $this->assertSame('Rafi Ahmed', $s->full_name);
        $this->assertSame('rafi@example.com', $s->email);
        $this->assertSame('127.0.0.1', $s->ip_address);

        Mail::assertQueued(ContactSubmissionReceived::class, fn ($mail) => $mail->hasTo(config('site.contact_recipient'))
            && $mail->hasReplyTo('rafi@example.com')
            && $mail->submission->is($s));
    }

    public function test_success_message_is_shown_after_redirect(): void
    {
        $this->followingRedirects()->post('/contact', $this->valid())
            ->assertOk()
            ->assertSee(ContactController::SUCCESS)
            ->assertSee('role="status"', false);
    }

    public function test_required_fields_and_formats_are_validated(): void
    {
        $this->from('/')->post('/contact', [
            'phone' => 'call me',
            'email' => 'not-an-email',
            'service' => 'Hacking',
            'referral_source' => 'Telepathy',
            'project_details' => 'short',
        ])->assertRedirect(route('home').'#contact')
            ->assertSessionHasErrors(['phone', 'email', 'service', 'referral_source', 'project_details']);

        $this->post('/contact', [])->assertSessionHasErrors(['phone', 'email', 'service', 'project_details'])
            ->assertSessionDoesntHaveErrors(['full_name', 'company_name', 'referral_source']);

        $this->assertDatabaseCount('contact_submissions', 0);
        Mail::assertNothingQueued();
    }

    public function test_errors_are_shown_inline_and_input_is_kept(): void
    {
        $this->followingRedirects()
            ->post('/contact', $this->valid(['email' => 'nope', 'company_name' => 'Kept Company']))
            ->assertOk()
            ->assertSee('id="email-error"', false)
            ->assertSee('aria-invalid="true"', false)
            ->assertSee('value="Kept Company"', false)
            ->assertSee('Please check the highlighted fields below.');
    }

    public function test_honeypot_pretends_success_but_stores_nothing(): void
    {
        $this->post('/contact', $this->valid(['website' => 'https://spam.example']))
            ->assertRedirect(route('home').'#contact')
            ->assertSessionHas('contact_success');

        $this->assertDatabaseCount('contact_submissions', 0);
        Mail::assertNothingQueued();
    }

    public function test_submissions_are_throttled(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/contact', $this->valid())->assertSessionHasNoErrors();
        }

        $this->post('/contact', $this->valid())
            ->assertRedirect(route('home').'#contact')
            ->assertSessionHasErrors('form')
            ->assertSessionHasInput('company_name', 'Acme Ltd');

        $this->assertDatabaseCount('contact_submissions', 5);
    }

    public function test_csrf_is_required(): void
    {
        // The test suite disables CSRF checks by default; make sure the middleware is on the route group.
        $this->get('/')->assertSee('name="_token"', false);
        $this->assertContains('web', app('router')->getRoutes()->getByName('contact.store')->gatherMiddleware());
    }

    public function test_mail_renders_and_escapes_user_input(): void
    {
        $s = ContactSubmission::factory()->create([
            'full_name' => '<b>Eve</b>',
            'project_details' => "<script>alert(1)</script>\nSecond line",
        ]);

        $html = (new ContactSubmissionReceived($s))->render();

        $this->assertStringNotContainsString('<script>', $html);
        $this->assertStringContainsString('&lt;script&gt;', $html);
        $this->assertStringContainsString('<br />', $html);
        $this->assertStringNotContainsString('<b>Eve</b>', $html);
    }
}
