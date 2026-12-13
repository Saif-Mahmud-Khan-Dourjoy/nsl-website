<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Faq;
use App\Models\Product;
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
        ]);
    }
}
