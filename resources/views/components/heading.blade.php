@props(['as' => 'h2'])
{{--
    Section heading: light sans with one or two words in Instrument Serif Italic.
    Wrap the serif words in <em>:  <x-heading as="h2">End-to-end digital <em>Expertise</em></x-heading>
    Size, weight and colour come from the caller's classes.
--}}
<{{ $as }} {{ $attributes->class(['heading text-balance']) }}>{{ $slot }}</{{ $as }}>
