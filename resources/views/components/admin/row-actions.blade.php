@props(['type', 'model', 'name', 'first' => false, 'last' => false])
{{-- Order arrows, edit and delete for one table row. --}}
<div class="flex items-center justify-end gap-1">
    <form method="POST" action="{{ route('admin.move', [$type, $model->id, 'up']) }}">
        @csrf @method('PATCH')
        <button type="submit" class="icon-btn" @disabled($first) title="Move up"><x-icon name="chevron-up" class="size-[18px]" /><span class="sr-only">Move {{ $name }} up</span></button>
    </form>
    <form method="POST" action="{{ route('admin.move', [$type, $model->id, 'down']) }}">
        @csrf @method('PATCH')
        <button type="submit" class="icon-btn" @disabled($last) title="Move down"><x-icon name="chevron-down" class="size-[18px]" /><span class="sr-only">Move {{ $name }} down</span></button>
    </form>
    <span class="mx-1 h-5 w-px bg-navy/10" aria-hidden="true"></span>
    <a href="{{ route("admin.{$type}.edit", $model) }}" class="icon-btn" title="Edit"><x-icon name="edit" class="size-[18px]" /><span class="sr-only">Edit {{ $name }}</span></a>
    <button type="button" class="icon-btn hover:!bg-red-50 hover:!text-red-600" title="Delete"
        @click="$dispatch('confirm-delete', { action: @js(route("admin.{$type}.destroy", $model)), name: @js($name), hasImage: @js(match ($type) { 'faqs', 'tech-phases' => false, 'testimonials' => (bool) $model->photo, default => true }) })">
        <x-icon name="trash" class="size-[18px]" /><span class="sr-only">Delete {{ $name }}</span>
    </button>
</div>
