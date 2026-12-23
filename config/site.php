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

    // Every contact form enquiry is mailed here (not shown on the site).
    'contact_recipient' => env('CONTACT_MAIL_TO', 'sales.global@neural-semiconductor.com'),

    'phone' => env('SITE_PHONE', '+880 1404-457867'),

    // Digits only, international format, for https://wa.me/<number>
    'whatsapp' => env('SITE_WHATSAPP', '8801404457867'),

    // Length of the Calendly event, shown in the "Schedule a Call" modal.
    'book_call_length' => env('SITE_BOOK_CALL_LENGTH', '30 min'),

    'location' => 'Dhaka · Bangladesh',

    // URL segment of the admin panel. Set a hard-to-guess value in production
    // (e.g. ADMIN_PATH=ns-7f3k9q-console) so /admin is just a 404.
    'admin_path' => trim(env('ADMIN_PATH', 'admin'), '/') ?: 'admin',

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
        ['label' => 'Products', 'href' => '#products'],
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
