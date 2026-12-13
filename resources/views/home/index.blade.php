<x-layouts.app>
    @include('home.sections.hero')
    @include('home.sections.clients', ['clients' => $clients])
    @include('home.sections.expertise')
    @include('home.sections.products', ['products' => $products])
    @include('home.sections.benefits')
    @include('home.sections.tech-stack')
    @include('home.sections.testimonials', ['testimonials' => $testimonials])
    @include('home.sections.faq', ['faqs' => $faqs])
    @include('home.sections.contact')
</x-layouts.app>
