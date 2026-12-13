@props([
    'name',
    'label',
    'value' => null,
    'type' => 'text',        // text | url | email | textarea
    'hint' => null,
    'max' => null,           // shows a character counter
    'required' => false,
    'rows' => 4,
    'placeholder' => null,
])
@php
    $id = 'f-'.$name;
    $hasError = $errors->has($name);
    $describedBy = trim(($hint ? "{$id}-hint " : '').($hasError ? "{$id}-error" : ''));
    $current = old($name, $value);
@endphp
<div {{ $attributes->class(['min-w-0']) }} @if ($max) x-data="counter({{ $max }})" @endif>
    <div class="flex items-baseline justify-between gap-3">
        <label for="{{ $id }}" class="field-label">{{ $label }}@if ($required)<span class="text-red-600" aria-hidden="true"> *</span>@endif</label>
        @if ($max)
            <span class="font-mono text-[11px] text-muted" :class="count > max && 'text-red-600'" aria-hidden="true"><span x-text="count">0</span>/{{ $max }}</span>
        @endif
    </div>
    @if ($type === 'textarea')
        <textarea id="{{ $id }}" name="{{ $name }}" rows="{{ $rows }}" class="field-input resize-y leading-relaxed"
            @if ($placeholder) placeholder="{{ $placeholder }}" @endif
            @if ($required) required @endif
            @if ($max) maxlength="{{ $max }}" @endif
            @if ($hasError) aria-invalid="true" @endif
            @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif>{{ $current }}</textarea>
    @else
        <input id="{{ $id }}" name="{{ $name }}" type="{{ $type }}" value="{{ $current }}" class="field-input"
            @if ($placeholder) placeholder="{{ $placeholder }}" @endif
            @if ($required) required @endif
            @if ($max) maxlength="{{ $max }}" @endif
            @if ($hasError) aria-invalid="true" @endif
            @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif>
    @endif
    @if ($hint)<p id="{{ $id }}-hint" class="field-hint">{{ $hint }}</p>@endif
    @error($name)<p id="{{ $id }}-error" class="field-error">{{ $message }}</p>@enderror
</div>
