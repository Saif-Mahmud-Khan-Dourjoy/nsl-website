@php
    use App\Models\Technology;
    $editing = $technology->exists;
@endphp
<x-layouts.admin :title="$editing ? 'Edit '.$technology->name : 'Add technology'" :heading="$editing ? $technology->name : 'Add technology'">
    <x-slot:breadcrumb><a href="{{ route('admin.technologies.index') }}" class="hover:text-navy">Technologies</a> / {{ $editing ? 'Edit' : 'New' }}</x-slot:breadcrumb>

    <x-admin.form-card
        :action="$editing ? route('admin.technologies.update', $technology) : route('admin.technologies.store')"
        :method="$editing ? 'PUT' : 'POST'"
        :cancel="route('admin.technologies.index')"
        :submit="$editing ? 'Save changes' : 'Create technology'"
        files
    >
        <x-admin.image-field name="icon" label="Icon" :current="$technology->icon_url" :required="! $editing"
            accept=".svg,.png,.webp,.jpg,.jpeg" aspect="aspect-[2/1] max-w-[360px]" contain dark
            hint="SVG works best (shown here on the same dark tile as on the site). PNG, WebP or JPG also work, up to 1 MB; they are resized to 128 × 128." />
        <x-admin.field name="name" label="Name" :value="$technology->name" required :max="80" hint="Used as the icon’s alt text, e.g. “PostgreSQL”." />

        <fieldset>
            <legend class="field-label">Show in the scrolling rows</legend>
            @php $row = old('row', $technology->row); @endphp
            <div class="mt-2 grid gap-2">
                @foreach (Technology::ROWS + ['' => 'Not in the rows (only as a tool on phase cards)'] as $value => $label)
                    <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-navy/10 px-4 py-3 transition has-[:checked]:border-navy has-[:checked]:bg-page/70">
                        <input type="radio" name="row" value="{{ $value }}" @checked((string) $row === (string) $value) class="size-4 accent-navy">
                        <span class="text-sm">{{ $label }}</span>
                    </label>
                @endforeach
            </div>
            @error('row')<p class="field-error">{{ $message }}</p>@enderror
        </fieldset>

        <x-slot:aside>
            <x-admin.toggle name="is_active" label="Visible on the site" :checked="$technology->is_active" />
            <p class="text-sm text-muted">Hidden technologies leave the rows and every phase card.</p>
        </x-slot:aside>
    </x-admin.form-card>
</x-layouts.admin>
