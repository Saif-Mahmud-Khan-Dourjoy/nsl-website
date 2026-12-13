@props(['name', 'label', 'checked' => false, 'hint' => null])
@php $on = (bool) old($name, $checked); @endphp
<label {{ $attributes->class(['flex cursor-pointer items-start justify-between gap-4 rounded-2xl border border-navy/10 bg-page/60 p-4 transition hover:border-navy/20']) }}>
    <span>
        <span class="block font-archivo text-[15px] font-medium text-navy">{{ $label }}</span>
        @if ($hint)<span class="mt-0.5 block text-[13px] text-muted">{{ $hint }}</span>@endif
    </span>
    <span class="relative mt-0.5 inline-flex shrink-0">
        <input type="hidden" name="{{ $name }}" value="0">
        <input type="checkbox" name="{{ $name }}" value="1" @checked($on) class="peer sr-only" role="switch">
        <span class="h-6 w-11 rounded-full bg-navy/15 transition peer-checked:bg-lime peer-focus-visible:ring-4 peer-focus-visible:ring-blue/25"></span>
        <span class="absolute top-0.5 left-0.5 size-5 rounded-full bg-white shadow transition peer-checked:translate-x-5"></span>
    </span>
</label>
