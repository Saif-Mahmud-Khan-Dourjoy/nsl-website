<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Faq;
use App\Models\Product;
use App\Models\Testimonial;
use App\Support\ImageStore;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ContentModelsTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_slug_is_generated_and_unique(): void
    {
        $a = Product::factory()->create(['name' => 'Tafuri HRMS', 'slug' => null]);
        $b = Product::factory()->create(['name' => 'Tafuri HRMS', 'slug' => null]);

        $this->assertSame('tafuri-hrms', $a->slug);
        $this->assertSame('tafuri-hrms-2', $b->slug);
    }

    public function test_new_records_are_appended_to_the_end(): void
    {
        $first = Faq::factory()->create();
        $second = Faq::factory()->create();

        $this->assertSame(1, $first->sort_order);
        $this->assertSame(2, $second->sort_order);
    }

    public function test_scopes(): void
    {
        Faq::factory()->create(['sort_order' => 5]);
        Faq::factory()->inactive()->create(['sort_order' => 1]);
        Faq::factory()->create(['sort_order' => 2]);

        $this->assertSame([2, 5], Faq::active()->ordered()->pluck('sort_order')->all());
    }

    public function test_old_image_is_deleted_when_replaced_and_on_delete(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('products/old.webp', 'x');
        Storage::disk('public')->put('products/new.webp', 'x');

        $product = Product::factory()->create(['image' => 'products/old.webp']);
        $product->update(['image' => 'products/new.webp']);

        Storage::disk('public')->assertMissing('products/old.webp');
        Storage::disk('public')->assertExists('products/new.webp');

        $product->delete();
        Storage::disk('public')->assertMissing('products/new.webp');
    }

    public function test_updating_other_fields_keeps_the_image(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('clients/logo.webp', 'x');

        $client = Client::factory()->create(['logo' => 'clients/logo.webp']);
        $client->update(['name' => 'Renamed']);

        Storage::disk('public')->assertExists('clients/logo.webp');
    }

    public function test_image_store_converts_raster_to_webp_and_resizes(): void
    {
        Storage::fake('public');
        $upload = UploadedFile::fake()->image('Big Photo.png', 3000, 1500);

        $path = ImageStore::store($upload, 'products', 1000);

        $this->assertStringStartsWith('products/big-photo-', $path);
        $this->assertStringEndsWith('.webp', $path);
        [$w, $h, $type] = getimagesize(Storage::disk('public')->path($path));
        $this->assertSame([1000, 500, IMAGETYPE_WEBP], [$w, $h, $type]);
    }

    public function test_seeder_loads_design_content_and_is_idempotent(): void
    {
        Storage::fake('public');

        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(2, Product::count());
        $this->assertSame(8, Client::count());
        $this->assertSame(2, Testimonial::count());
        $this->assertSame(5, Faq::count());
        $this->assertTrue(Testimonial::where('is_placeholder', false)->doesntExist());
        $this->assertSame(['Shodesh Group', 'intelleXis'], Client::ordered()->limit(2)->pluck('name')->all());
        Storage::disk('public')->assertExists(Product::first()->image);
        $this->assertCount(8, Storage::disk('public')->files('clients'));

        $this->get('/')->assertOk()->assertSee('Tafuri HRMS')->assertSee('How fast can you start?');
    }
}
