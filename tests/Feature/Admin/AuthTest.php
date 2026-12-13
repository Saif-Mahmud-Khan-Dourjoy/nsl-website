<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public static function protectedRoutes(): array
    {
        return [
            ['/admin'],
            ['/admin/products'],
            ['/admin/products/create'],
            ['/admin/clients'],
            ['/admin/testimonials'],
            ['/admin/faqs'],
        ];
    }

    #[DataProvider('protectedRoutes')]
    public function test_guests_are_sent_to_the_login_page(string $uri): void
    {
        $this->get($uri)->assertRedirect(route('admin.login'));
    }

    public function test_guests_cannot_change_content(): void
    {
        $this->post('/admin/faqs', ['question' => 'Q?', 'answer' => 'A'])->assertRedirect(route('admin.login'));
        $this->assertDatabaseCount('faqs', 0);
    }

    public function test_login_page_renders(): void
    {
        $this->get('/admin/login')
            ->assertOk()
            ->assertSee('name="email"', false)
            ->assertSee('name="password"', false)
            ->assertSee('noindex', false);
    }

    public function test_there_is_no_registration(): void
    {
        $this->get('/register')->assertNotFound();
        $this->get('/admin/register')->assertNotFound();
    }

    public function test_admin_can_log_in_and_out(): void
    {
        $user = User::factory()->create(['email' => 'admin@example.com', 'password' => Hash::make('correct-horse-battery')]);

        $this->post('/admin/login', ['email' => 'ADMIN@example.com', 'password' => 'correct-horse-battery'])
            ->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($user);

        $this->get('/admin/login')->assertRedirect(route('admin.dashboard'));

        $this->post('/admin/logout')->assertRedirect(route('admin.login'));
        $this->assertGuest();
    }

    public function test_login_returns_to_the_intended_page(): void
    {
        User::factory()->create(['email' => 'admin@example.com', 'password' => Hash::make('correct-horse-battery')]);

        $this->get('/admin/faqs');
        $this->post('/admin/login', ['email' => 'admin@example.com', 'password' => 'correct-horse-battery'])
            ->assertRedirect('/admin/faqs');
    }

    public function test_wrong_password_is_rejected(): void
    {
        User::factory()->create(['email' => 'admin@example.com', 'password' => Hash::make('correct-horse-battery')]);

        $this->from('/admin/login')
            ->post('/admin/login', ['email' => 'admin@example.com', 'password' => 'wrong'])
            ->assertRedirect('/admin/login')
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_login_is_rate_limited_after_five_failures(): void
    {
        User::factory()->create(['email' => 'admin@example.com', 'password' => Hash::make('correct-horse-battery')]);

        for ($i = 0; $i < 5; $i++) {
            $this->post('/admin/login', ['email' => 'admin@example.com', 'password' => 'wrong']);
        }

        $this->post('/admin/login', ['email' => 'admin@example.com', 'password' => 'correct-horse-battery'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->assertStringContainsString('seconds', session('errors')->first('email'));

        RateLimiter::clear('admin-login|admin@example.com|127.0.0.1');
    }

    public function test_admin_seeder_uses_env_credentials_and_never_resets_the_password(): void
    {
        config(['admin.name' => 'Owner', 'admin.email' => 'owner@example.com', 'admin.password' => 'a-long-enough-password']);

        $this->seed(AdminUserSeeder::class);
        $user = User::where('email', 'owner@example.com')->sole();
        $this->assertTrue(Hash::check('a-long-enough-password', $user->password));

        config(['admin.password' => 'another-long-password']);
        $this->seed(AdminUserSeeder::class);
        $this->assertSame(1, User::count());
        $this->assertTrue(Hash::check('a-long-enough-password', $user->fresh()->password));
    }

    public function test_admin_seeder_skips_weak_or_missing_passwords(): void
    {
        config(['admin.email' => 'owner@example.com', 'admin.password' => 'short']);
        $this->seed(AdminUserSeeder::class);

        $this->assertSame(0, User::count());
    }
}
