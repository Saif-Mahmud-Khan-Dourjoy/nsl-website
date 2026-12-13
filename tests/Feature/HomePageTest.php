<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Faq;
use App\Models\Product;
use App\Models\Testimonial;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    private function seedContent(): void
    {
        Client::factory()->count(3)->create();
        Product::factory()->count(2)->create();
        Testimonial::factory()->count(2)->create();
        Faq::factory()->count(3)->create();
    }

    public function test_every_section_renders(): void
    {
        $this->seedContent();
        $response = $this->get('/');

        $response->assertOk();
        foreach (['hero', 'clients', 'expertise', 'products', 'benefits', 'tech', 'stories', 'faq', 'contact'] as $id) {
            $response->assertSee('id="'.$id.'"', false);
        }
    }

    public function test_static_copy_from_config_is_shown(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('AI/ML')
            ->assertDontSee('AL/ML')
            ->assertSee('landing-animation-feedback')
            ->assertSee('Discover &amp; strategy', false);
    }

    public function test_contact_form_has_csrf_honeypot_and_required_fields(): void
    {
        $html = $this->get('/')->getContent();

        $this->assertStringContainsString('name="_token"', $html);
        $this->assertStringContainsString('name="website"', $html);
        foreach (['phone', 'email', 'service', 'project_details'] as $field) {
            $this->assertMatchesRegularExpression('/name="'.$field.'"[^>]*required/', $html);
        }
        foreach (config('home.services') as $service) {
            $this->assertStringContainsString('value="'.e($service).'"', $html);
        }
    }

    public function test_faq_first_item_is_open(): void
    {
        Faq::factory()->count(2)->create();

        $this->get('/')->assertSeeInOrder(['id="faq-q-0"', 'aria-expanded="true"'], false);
    }

    public function test_inactive_records_are_hidden(): void
    {
        Client::factory()->create(['name' => 'Visible Client']);
        Client::factory()->inactive()->create(['name' => 'Hidden Client']);
        Product::factory()->create(['name' => 'Visible Product']);
        Product::factory()->inactive()->create(['name' => 'Hidden Product']);
        Testimonial::factory()->create(['person_name' => 'Visible Person']);
        Testimonial::factory()->inactive()->create(['person_name' => 'Hidden Person']);
        Faq::factory()->create(['question' => 'Visible question?']);
        Faq::factory()->inactive()->create(['question' => 'Hidden question?']);

        $this->get('/')
            ->assertSee(['Visible Client', 'Visible Product', 'Visible Person', 'Visible question?'])
            ->assertDontSee(['Hidden Client', 'Hidden Product', 'Hidden Person', 'Hidden question?']);
    }

    public function test_only_featured_products_are_shown(): void
    {
        Product::factory()->create(['name' => 'Featured One']);
        Product::factory()->notFeatured()->create(['name' => 'Not Featured']);

        $this->get('/')->assertSee('Featured One')->assertDontSee('Not Featured');
    }

    public function test_records_follow_sort_order(): void
    {
        Faq::factory()->create(['question' => 'Third?', 'sort_order' => 30]);
        Faq::factory()->create(['question' => 'First?', 'sort_order' => 10]);
        Faq::factory()->create(['question' => 'Second?', 'sort_order' => 20]);
        Product::factory()->create(['name' => 'Product B', 'sort_order' => 2]);
        Product::factory()->create(['name' => 'Product A', 'sort_order' => 1]);

        $this->get('/')
            ->assertSeeInOrder(['First?', 'Second?', 'Third?'])
            ->assertSeeInOrder(['Product A', 'Product B']);
    }

    public function test_empty_dynamic_sections_are_hidden(): void
    {
        $response = $this->get('/')->assertOk();

        foreach (['clients', 'products', 'stories', 'faq'] as $id) {
            $response->assertDontSee('id="'.$id.'"', false);
        }
        // Static sections still render.
        $response->assertSee('id="expertise"', false)->assertSee('id="contact"', false);
    }

    public function test_single_product_has_no_slider_controls(): void
    {
        Product::factory()->create();

        $this->get('/')->assertDontSee('Next product');
    }

    public function test_testimonial_video_button_only_for_supported_urls(): void
    {
        Testimonial::factory()->create(['person_name' => 'With Video', 'photo' => 'testimonials/a.webp', 'video_url' => 'https://youtu.be/aqz-KE-bpKQ']);
        Testimonial::factory()->create(['person_name' => 'Bad Video', 'photo' => 'testimonials/b.webp', 'video_url' => 'https://evil.example.com/x.mp4']);

        $this->get('/')
            ->assertSee('Play video story from With Video')
            ->assertDontSee('Play video story from Bad Video');
    }
}
