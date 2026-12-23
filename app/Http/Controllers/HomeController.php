<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Faq;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Technology;
use App\Models\TechPhase;
use App\Models\Testimonial;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('home.index', [
            'clients' => Client::active()->ordered()->get(['id', 'name', 'logo', 'website_url']),
            'products' => Product::active()->featured()->ordered()->get(['id', 'name', 'slug', 'short_description', 'image', 'url']),
            'testimonials' => Testimonial::active()->ordered()->get(),
            'faqs' => Faq::active()->ordered()->get(['id', 'question', 'answer']),
            'technologies' => Technology::active()->ordered()->whereNotNull('row')->get(['id', 'name', 'icon', 'row']),
            'phases' => TechPhase::active()->ordered()
                ->with(['technologies' => fn ($q) => $q->active()->select('technologies.id', 'name', 'icon')])
                ->get(['id', 'title', 'produces']),
            // Stack coverage pill and paragraph: edited on the admin Technologies page, config/home.php as the default.
            'techCopy' => [
                'label' => Setting::lookup('tech.label', config('home.tech.label')),
                'text' => Setting::lookup('tech.text', config('home.tech.text')),
            ],
        ]);
    }
}
