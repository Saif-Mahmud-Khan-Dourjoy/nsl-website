<?php

namespace Tests\Feature\Admin;

use App\Models\Client;
use App\Models\ContactSubmission;
use App\Models\Faq;
use App\Models\Product;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ContentManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->actingAs(User::factory()->create());
    }

    private function png(string $name = 'shot.png', int $w = 1200, int $h = 680): UploadedFile
    {
        return UploadedFile::fake()->image($name, $w, $h);
    }

    public function test_dashboard_shows_counts(): void
    {
        Product::factory()->count(2)->create();
        Product::factory()->inactive()->create();
        Faq::factory()->count(4)->create();
        Testimonial::factory()->create(['is_placeholder' => true]);
        ContactSubmission::factory()->count(3)->create();

        $this->get('/admin')
            ->assertOk()
            ->assertViewHas('stats', fn ($stats) => $stats['products']['total'] === 3 && $stats['products']['active'] === 2 && $stats['faqs']['total'] === 4)
            ->assertViewHas('placeholderTestimonials', 1)
            ->assertSee('Products')
            ->assertSee('Before launch');
    }

    public function test_every_admin_page_renders(): void
    {
        $product = Product::factory()->create();
        $client = Client::factory()->create();
        $testimonial = Testimonial::factory()->create(['is_placeholder' => true, 'video_url' => 'https://youtu.be/dQw4w9WgXcQ']);
        $faq = Faq::factory()->create();

        foreach (['products' => $product, 'clients' => $client, 'testimonials' => $testimonial, 'faqs' => $faq] as $type => $model) {
            $this->get("/admin/{$type}")->assertOk()->assertSee(route("admin.{$type}.edit", $model), false);
            $this->get("/admin/{$type}/create")->assertOk()->assertSee('name="_token"', false);
            $this->get("/admin/{$type}/{$model->id}/edit")->assertOk()->assertSee('name="_method" value="PUT"', false);
        }

        $this->get('/admin/testimonials')->assertSee('Placeholder');
    }

    public function test_empty_lists_show_an_empty_state(): void
    {
        $this->get('/admin/products')->assertOk()->assertSee('No products yet');
    }

    public function test_product_can_be_created_with_an_image(): void
    {
        $this->post('/admin/products', [
            'name' => 'Tafuri HRMS',
            'short_description' => 'People operations in one place.',
            'url' => 'https://example.com/hrms',
            'image' => $this->png(),
            'is_active' => '1',
            'is_featured' => '1',
        ])->assertRedirect(route('admin.products.index'))->assertSessionHas('status');

        $product = Product::sole();
        $this->assertSame('tafuri-hrms', $product->slug);
        $this->assertStringEndsWith('.webp', $product->image);
        Storage::disk('public')->assertExists($product->image);
    }

    public function test_product_validation(): void
    {
        $this->from('/admin/products/create')->post('/admin/products', [
            'name' => '',
            'short_description' => str_repeat('a', 301),
            'url' => 'javascript:alert(1)',
        ])->assertRedirect('/admin/products/create')
            ->assertSessionHasErrors(['name', 'short_description', 'url', 'image']);

        $this->assertDatabaseCount('products', 0);
    }

    public function test_product_rejects_svg_and_fake_images(): void
    {
        $svg = UploadedFile::fake()->createWithContent('logo.svg', '<svg xmlns="http://www.w3.org/2000/svg"><rect width="10" height="10"/></svg>');
        $fake = UploadedFile::fake()->createWithContent('photo.png', '<?php echo "hi"; ?>');

        $this->post('/admin/products', ['name' => 'A', 'short_description' => 'B', 'image' => $svg])->assertSessionHasErrors('image');
        $this->post('/admin/products', ['name' => 'A', 'short_description' => 'B', 'image' => $fake])->assertSessionHasErrors('image');
        $this->assertDatabaseCount('products', 0);
    }

    public function test_replacing_a_product_image_deletes_the_old_file(): void
    {
        $this->post('/admin/products', ['name' => 'Tafuri', 'short_description' => 'One', 'image' => $this->png()]);
        $product = Product::sole();
        $old = $product->image;

        $this->put("/admin/products/{$product->id}", [
            'name' => 'Tafuri', 'short_description' => 'Two', 'image' => $this->png('new.png'), 'is_active' => '1', 'is_featured' => '0',
        ])->assertRedirect(route('admin.products.index'));

        $product->refresh();
        $this->assertNotSame($old, $product->image);
        $this->assertFalse($product->is_featured);
        Storage::disk('public')->assertMissing($old);
        Storage::disk('public')->assertExists($product->image);
    }

    public function test_updating_without_an_image_keeps_it(): void
    {
        $this->post('/admin/products', ['name' => 'Tafuri', 'short_description' => 'One', 'image' => $this->png()]);
        $product = Product::sole();

        $this->put("/admin/products/{$product->id}", ['name' => 'Tafuri', 'short_description' => 'Two', 'slug' => 'tafuri'])
            ->assertSessionHasNoErrors();

        Storage::disk('public')->assertExists($product->fresh()->image);
    }

    public function test_product_slug_must_be_unique(): void
    {
        Product::factory()->create(['slug' => 'taken']);
        $other = Product::factory()->create();

        $this->put("/admin/products/{$other->id}", ['name' => 'X', 'short_description' => 'Y', 'slug' => 'taken'])
            ->assertSessionHasErrors('slug');
    }

    public function test_deleting_a_product_removes_its_file(): void
    {
        $this->post('/admin/products', ['name' => 'Tafuri', 'short_description' => 'One', 'image' => $this->png()]);
        $product = Product::sole();

        $this->delete("/admin/products/{$product->id}")->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseCount('products', 0);
        Storage::disk('public')->assertMissing($product->image);
    }

    public function test_client_svg_logo_is_sanitised(): void
    {
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="120" height="40" onload="alert(1)">'
            .'<script>alert(document.cookie)</script><rect width="120" height="40" fill="#0B1D3A"/></svg>';

        $this->post('/admin/clients', [
            'name' => 'Acme',
            'logo' => UploadedFile::fake()->createWithContent('acme.svg', $svg),
            'is_active' => '1',
        ])->assertRedirect(route('admin.clients.index'));

        $client = Client::sole();
        $this->assertStringEndsWith('.svg', $client->logo);
        $stored = Storage::disk('public')->get($client->logo);
        $this->assertStringContainsString('<rect', $stored);
        $this->assertStringNotContainsStringIgnoringCase('script', $stored);
        $this->assertStringNotContainsStringIgnoringCase('onload', $stored);
    }

    public function test_client_rejects_broken_svg(): void
    {
        $this->post('/admin/clients', [
            'name' => 'Acme',
            'logo' => UploadedFile::fake()->createWithContent('acme.svg', 'not really <svg'),
        ])->assertSessionHasErrors('logo');

        $this->assertDatabaseCount('clients', 0);
    }

    public function test_client_raster_logo_is_resized(): void
    {
        $this->post('/admin/clients', ['name' => 'Acme', 'logo' => $this->png('acme.png', 1200, 400)])
            ->assertSessionHasNoErrors();

        $size = getimagesizefromstring(Storage::disk('public')->get(Client::sole()->logo));
        $this->assertLessThanOrEqual(600, $size[0]);
        $this->assertLessThanOrEqual(106, $size[1]);
    }

    public function test_testimonial_crud_with_photo_removal(): void
    {
        $data = [
            'company_label' => 'ACME',
            'quote' => 'They shipped on time.',
            'person_name' => 'Rafi Ahmed',
            'designation' => 'CTO',
            'company' => 'Acme Ltd',
            'location' => 'Dhaka',
            'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
            'is_active' => '1',
            'is_placeholder' => '0',
        ];

        $this->post('/admin/testimonials', $data + ['photo' => $this->png('rafi.jpg', 800, 1000)])
            ->assertRedirect(route('admin.testimonials.index'));
        $t = Testimonial::sole();
        Storage::disk('public')->assertExists($t->photo);
        $this->assertNotNull($t->video_embed_url);

        $this->put("/admin/testimonials/{$t->id}", $data + ['remove_photo' => '1'])->assertSessionHasNoErrors();
        $this->assertNull($t->fresh()->photo);
        Storage::disk('public')->assertMissing($t->photo);
    }

    public function test_testimonial_video_must_be_youtube_or_vimeo(): void
    {
        $this->post('/admin/testimonials', [
            'company_label' => 'ACME', 'quote' => 'Q', 'person_name' => 'P', 'designation' => 'D', 'company' => 'C',
            'video_url' => 'https://evil.example.com/video',
        ])->assertSessionHasErrors('video_url');
    }

    public function test_faq_crud(): void
    {
        $this->post('/admin/faqs', ['question' => 'How long?', 'answer' => 'Six weeks.', 'is_active' => '1'])
            ->assertRedirect(route('admin.faqs.index'));
        $faq = Faq::sole();

        $this->put("/admin/faqs/{$faq->id}", ['question' => 'How long does it take?', 'answer' => 'Six weeks.', 'is_active' => '0']);
        $this->assertSame('How long does it take?', $faq->fresh()->question);
        $this->assertFalse($faq->fresh()->is_active);

        $this->post('/admin/faqs', ['question' => '', 'answer' => ''])->assertSessionHasErrors(['question', 'answer']);

        $this->delete("/admin/faqs/{$faq->id}");
        $this->assertDatabaseCount('faqs', 0);
    }

    public function test_active_toggle(): void
    {
        $faq = Faq::factory()->create(['is_active' => true]);

        $this->from('/admin/faqs')->patch("/admin/faqs/{$faq->id}/toggle")->assertRedirect('/admin/faqs');
        $this->assertFalse($faq->fresh()->is_active);

        $this->patch("/admin/faqs/{$faq->id}/toggle");
        $this->assertTrue($faq->fresh()->is_active);
    }

    public function test_move_up_and_down(): void
    {
        [$a, $b, $c] = Faq::factory()->count(3)->create();

        $this->from('/admin/faqs')->patch("/admin/faqs/{$c->id}/move/up")->assertRedirect('/admin/faqs');
        $this->assertSame([$a->id, $c->id, $b->id], Faq::ordered()->pluck('id')->all());

        $this->patch("/admin/faqs/{$a->id}/move/down");
        $this->assertSame([$c->id, $a->id, $b->id], Faq::ordered()->pluck('id')->all());

        $this->patch("/admin/faqs/{$c->id}/move/up")->assertSessionHas('status', 'Already at the top.');
        $this->assertSame([$c->id, $a->id, $b->id], Faq::ordered()->pluck('id')->all());
    }

    public function test_unknown_types_and_directions_404(): void
    {
        $faq = Faq::factory()->create();

        $this->patch("/admin/users/{$faq->id}/toggle")->assertNotFound();
        $this->patch("/admin/faqs/{$faq->id}/move/sideways")->assertNotFound();
        $this->patch('/admin/faqs/999/toggle')->assertNotFound();
    }

    public function test_index_paginates(): void
    {
        Faq::factory()->count(20)->create();

        $this->get('/admin/faqs')->assertOk()->assertSee('?page=2', false);
        $this->get('/admin/faqs?page=2')->assertOk();
    }
}
