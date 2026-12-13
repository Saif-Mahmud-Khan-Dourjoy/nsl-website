@props(['action', 'method' => 'POST', 'cancel', 'submit' => 'Save', 'files' => false])
{{-- Two-column form: main fields in the slot, settings in the "aside" slot. --}}
<form method="POST" action="{{ $action }}" @if ($files) enctype="multipart/form-data" @endif novalidate class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_340px] lg:items-start">
    @csrf
    @if ($method !== 'POST') @method($method) @endif

    <div class="admin-card space-y-6 p-6 sm:p-8">
        {{ $slot }}
    </div>

    <div class="space-y-4 lg:sticky lg:top-8">
        @isset($aside)
            <div class="admin-card space-y-3 p-5">{{ $aside }}</div>
        @endisset
        <div class="admin-card flex flex-col gap-3 p-5">
            <button type="submit" class="btn-primary w-full">{{ $submit }}</button>
            <a href="{{ $cancel }}" class="btn-ghost w-full">Cancel</a>
        </div>
    </div>
</form>
