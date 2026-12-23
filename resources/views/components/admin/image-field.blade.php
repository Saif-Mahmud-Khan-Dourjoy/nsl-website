@props([
    'name',
    'label',
    'current' => null,      // URL of the stored image
    'required' => false,
    'accept' => '.jpg,.jpeg,.png,.webp',
    'hint' => 'JPG, PNG or WebP, up to 2 MB. Converted to WebP automatically.',
    'aspect' => 'aspect-[16/9]',
    'contain' => false,
    'removable' => false,   // shows a "remove image" checkbox for optional images
    'dark' => false,        // preview on a dark tile (for light icons, as they appear on the site)
])
@php $id = 'f-'.$name; $hasError = $errors->has($name); @endphp
<div {{ $attributes }} x-data="imageField(@js($current))">
    <p class="field-label" id="{{ $id }}-label">{{ $label }}@if ($required)<span class="text-red-600" aria-hidden="true"> *</span>@endif</p>
    <label
        for="{{ $id }}"
        @dragover.prevent="dragging = true"
        @dragleave.prevent="dragging = false"
        @drop.prevent="drop($event)"
        class="group relative flex {{ $aspect }} w-full cursor-pointer items-center justify-center overflow-hidden rounded-2xl border-2 border-dashed {{ $dark ? 'bg-[#121821]' : 'bg-page/70' }} transition"
        :class="dragging ? 'border-blue bg-blue/5' : '{{ $hasError ? 'border-red-400' : 'border-navy/15 hover:border-navy/30' }}'"
    >
        <template x-if="preview">
            <img :src="preview" alt="" class="absolute inset-0 size-full {{ $contain ? 'object-contain p-6' : 'object-cover' }}">
        </template>
        <div class="relative flex flex-col items-center gap-2 rounded-2xl px-5 py-4 text-center transition"
             :class="preview ? 'bg-navy/70 text-white opacity-0 backdrop-blur-sm group-hover:opacity-100 group-focus-within:opacity-100' : '{{ $dark ? 'text-white/60' : 'text-navy/60' }}'">
            <x-icon name="upload" class="size-6" />
            <span class="text-sm font-medium" x-text="preview ? 'Replace image' : 'Drop an image or click to upload'">Drop an image or click to upload</span>
        </div>
        <input
            x-ref="input"
            id="{{ $id }}"
            name="{{ $name }}"
            type="file"
            accept="{{ $accept }}"
            class="sr-only"
            @change="pick($event.target.files)"
            @if ($required) required @endif
            @if ($hasError) aria-invalid="true" aria-describedby="{{ $id }}-error" @endif
        >
    </label>
    <p class="field-hint" x-show="fileName" x-text="fileName" x-cloak></p>
    <p class="field-hint" x-show="!fileName">{{ $hint }}</p>
    @error($name)<p id="{{ $id }}-error" class="field-error">{{ $message }}</p>@enderror
    @if ($removable && $current)
        <label class="mt-3 inline-flex items-center gap-2 text-sm text-navy/80">
            <input type="checkbox" name="remove_{{ $name }}" value="1" class="size-4 rounded border-navy/30 accent-red-600" @checked(old('remove_'.$name))>
            Remove the current image
        </label>
    @endif
</div>
