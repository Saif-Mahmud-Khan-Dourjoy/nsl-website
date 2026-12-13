@props(['icon', 'title', 'text', 'href', 'action'])
<div class="admin-card flex flex-col items-center px-6 py-16 text-center">
    <span class="grid size-14 place-items-center rounded-2xl bg-page text-navy/50"><x-icon :name="$icon" class="size-7" /></span>
    <h2 class="mt-5 text-xl font-semibold tracking-[-0.4px]">{{ $title }}</h2>
    <p class="mt-2 max-w-[420px] text-[15px] text-muted">{{ $text }}</p>
    <a href="{{ $href }}" class="btn-primary mt-6"><x-icon name="plus" class="size-[18px]" /> {{ $action }}</a>
</div>
