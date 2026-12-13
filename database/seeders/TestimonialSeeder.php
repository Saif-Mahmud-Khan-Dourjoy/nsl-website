<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use App\Support\ImageStore;
use Illuminate\Database\Seeder;

/**
 * PLACEHOLDER DATA: the design's sample stories. Marked is_placeholder; replace before launch.
 */
class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $stories = [
            [
                'company_label' => 'Ledgerline',
                'quote' => 'They cut our onboarding from nine screens to three, and support tickets dropped by a third in the first month.',
                'person_name' => 'Dana Whitcomb',
                'designation' => 'VP Product',
                'company' => 'Ledgerline',
                'location' => 'New York, USA',
                'photo' => 'portrait-2.png',
                // Public sample video so the modal can be tested. Replace with the real story.
                'video_url' => 'https://www.youtube.com/watch?v=aqz-KE-bpKQ',
            ],
            [
                'company_label' => 'Kestrel',
                'quote' => 'We had eighteen months of clinical feedback and no way through it. Neural Soft turned it into a roadmap our engineers could actually build.',
                'person_name' => 'Samir Osei',
                'designation' => 'Founder',
                'company' => 'Kestrel Health',
                'location' => 'London, United Kingdom',
                'photo' => null,
                'video_url' => null,
            ],
        ];

        foreach ($stories as $i => $story) {
            if (Testimonial::where('person_name', $story['person_name'])->where('company', $story['company'])->exists()) {
                continue;
            }

            $story['photo'] = $story['photo']
                ? ImageStore::store(base_path("design/assets/testimonials/{$story['photo']}"), 'testimonials', 1400, null, 80, $story['person_name'])
                : null;

            Testimonial::create($story + ['is_placeholder' => true, 'is_active' => true, 'sort_order' => $i + 1]);
        }
    }
}
