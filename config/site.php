<?php

/*
|--------------------------------------------------------------------------
| Neural Soft site settings
|--------------------------------------------------------------------------
| Contact details and outbound links. Values come from .env so they can be
| changed per environment without touching templates.
*/

return [

    'name' => env('APP_NAME', 'Neural Soft'),

    'tagline' => 'AI Powered Enterprise Software Solution',

    'description' => 'Neural Soft is a software company in Dhaka building AI powered enterprise software, SaaS, web and mobile products that drive results.',

    'email' => env('SITE_EMAIL', 'hello@neuralsoft.com'),

    'phone' => env('SITE_PHONE', '+880 1404-457867'),

    // Digits only, international format, for https://wa.me/<number>
    'whatsapp' => env('SITE_WHATSAPP', '8801404457867'),

    'location' => 'Dhaka · Bangladesh',

    'links' => [
        'book_call' => env('SITE_BOOK_CALL_URL', '#contact'),
        'all_products' => env('SITE_ALL_PRODUCTS_URL', '#products'),
        'facebook' => env('SITE_FACEBOOK_URL', '#'),
        'linkedin' => env('SITE_LINKEDIN_URL', '#'),
        'careers' => env('SITE_CAREERS_URL', '#'),
    ],

    // Floating nav. Unbuilt pages scroll to the matching home section.
    'nav' => [
        ['label' => 'Home', 'href' => '#top'],
        ['label' => 'Product', 'href' => '#products'],
        ['label' => 'Start a Project', 'href' => '#contact', 'cta' => true],
        ['label' => 'Services', 'href' => '#expertise'],
    ],

    // "More" dropdown (stub until more pages exist; logged in design/MISSING.md)
    'nav_more' => [
        ['label' => 'Client Stories', 'href' => '#stories'],
        ['label' => 'FAQ', 'href' => '#faq'],
        ['label' => 'Careers', 'href' => env('SITE_CAREERS_URL', '#')],
        ['label' => 'Contact', 'href' => '#contact'],
    ],

];
