@php
    use App\Http\Requests\Admin\TechPhaseRequest;
    $editing = $phase->exists;
@endphp
<x-layouts.admin :title="$editing ? 'Edit '.$phase->title : 'Add phase card'" :heading="$editing ? $phase->title : 'Add phase card'">
    <x-slot:breadcrumb><a href="{{ route('admin.tech-phases.index') }}" class="hover:text-navy">Phase cards</a> / {{ $editing ? 'Edit' : 'New' }}</x-slot:breadcrumb>

    <x-admin.form-card
        :action="$editing ? route('admin.tech-phases.update', $phase) : route('admin.tech-phases.store')"
        :method="$editing ? 'PUT' : 'POST'"
        :cancel="route('admin.tech-phases.index')"
        :submit="$editing ? 'Save changes' : 'Create phase card'"
    >
        <x-admin.field name="title" label="Title" :value="$phase->title" required :max="80" hint="e.g. “Discover & strategy”. The number (01, 02…) comes from the card’s position in the list." />

        <x-admin.field name="produces_text" label="Produces" type="textarea" :rows="4" required
            :value="implode(PHP_EOL, $phase->produces ?? [])"
            :hint="'One item per line, up to '.TechPhaseRequest::MAX_PRODUCES.' (40 characters each). Shown as tags on the card.'" />
        @error('produces')<p class="field-error -mt-4">{{ $message }}</p>@enderror
        @error('produces.*')<p class="field-error -mt-4">{{ $message }}</p>@enderror

        <fieldset>
            <legend class="field-label">Tools</legend>
            <p class="field-hint mt-0">Pick up to 6. They appear on the card in the order of the Technologies list.</p>
            @if ($technologies->isEmpty())
                <p class="mt-3 text-sm text-muted">No technologies yet. <a href="{{ route('admin.technologies.create') }}" class="text-blue underline">Add one first.</a></p>
            @else
                <div class="mt-3 grid grid-cols-2 gap-2 sm:grid-cols-3 xl:grid-cols-4">
                    @foreach ($technologies as $technology)
                        <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-navy/10 px-3 py-2.5 transition has-[:checked]:border-navy has-[:checked]:bg-page/70 {{ $technology->is_active ? '' : 'opacity-60' }}">
                            <input type="checkbox" name="technologies[]" value="{{ $technology->id }}" @checked(in_array($technology->id, array_map('intval', $selected), true)) class="size-4 shrink-0 accent-navy">
                            <span class="grid size-8 shrink-0 place-items-center rounded-lg bg-[#121821]">
                                <img src="{{ $technology->icon_url }}" alt="" loading="lazy" class="size-[18px] object-contain">
                            </span>
                            <span class="min-w-0 truncate text-sm">{{ $technology->name }}@unless ($technology->is_active) <span class="text-muted">(hidden)</span>@endunless</span>
                        </label>
                    @endforeach
                </div>
            @endif
            @error('technologies')<p class="field-error">{{ $message }}</p>@enderror
        </fieldset>

        <x-slot:aside>
            <x-admin.toggle name="is_active" label="Visible on the site" :checked="$phase->is_active" />
            <p class="text-sm text-muted">The site shows up to four cards in a row, joined to the icon rows by connector lines.</p>
        </x-slot:aside>
    </x-admin.form-card>
</x-layouts.admin>
