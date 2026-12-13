@php $editing = $client->exists; @endphp
<x-layouts.admin :title="$editing ? 'Edit '.$client->name : 'Add client'" :heading="$editing ? $client->name : 'Add client'">
    <x-slot:breadcrumb><a href="{{ route('admin.clients.index') }}" class="hover:text-navy">Clients</a> / {{ $editing ? 'Edit' : 'New' }}</x-slot:breadcrumb>

    <x-admin.form-card
        :action="$editing ? route('admin.clients.update', $client) : route('admin.clients.store')"
        :method="$editing ? 'PUT' : 'POST'"
        :cancel="route('admin.clients.index')"
        :submit="$editing ? 'Save changes' : 'Create client'"
        files
    >
        <x-admin.image-field name="logo" label="Logo" :current="$client->logo_url" :required="! $editing"
            accept=".svg,.png,.webp,.jpg,.jpeg" aspect="aspect-[3/1]" contain
            hint="SVG, PNG, WebP or JPG, up to 2 MB. SVGs are cleaned of scripts; images are resized to fit 600 × 106." />
        <x-admin.field name="name" label="Client name" :value="$client->name" required :max="120" hint="Used as the logo’s alt text." />
        <x-admin.field name="website_url" label="Website" type="url" :value="$client->website_url" placeholder="https://" hint="Optional, for your reference." />

        <x-slot:aside>
            <x-admin.toggle name="is_active" label="Visible on the site" :checked="$client->is_active" />
        </x-slot:aside>
    </x-admin.form-card>
</x-layouts.admin>
