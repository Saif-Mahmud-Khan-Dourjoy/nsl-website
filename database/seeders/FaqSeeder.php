<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    public function run(): void
    {
        // Only the first answer is designed; answers 2 to 5 are placeholders (design/MISSING.md).
        $faqs = [
            ['How do engagements usually start?', 'With a paid two-week discovery: we audit the product, talk to your users and team, and come back with a scoped plan and a fixed price for the build phase.'],
            ['Can you work alongside our in-house team?', 'Yes. We often embed with in-house designers and engineers, share your tools and rituals, and hand over cleanly when the work is done.'],
            ['Do you build as well as design?', 'Yes. The same team takes a product from discovery and design through development, launch and ongoing support.'],
            ['What does a project cost?', 'It depends on scope. After discovery you get a fixed price for the build phase, so there are no surprises.'],
            ['How fast can you start?', 'Usually within one to two weeks of signing, depending on the team the work needs.'],
        ];

        foreach ($faqs as $i => [$question, $answer]) {
            Faq::firstOrCreate(['question' => $question], ['answer' => $answer, 'is_active' => true, 'sort_order' => $i + 1]);
        }
    }
}
