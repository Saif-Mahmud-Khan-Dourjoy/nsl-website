@php $editing = $product->exists; @endphp
<x-layouts.admin :title="$editing ? 'Edit '.$product->name : 'Add product'" :heading="$editing ? $product->name : 'Add product'">
    <x-slot:breadcrumb><a href="{{ route('admin.products.index') }}" class="hover:text-navy">Products</a> / {{ $editing ? 'Edit' : 'New' }}</x-slot:breadcrumb>

    <x-admin.form-card
        :action="$editing ? route('admin.products.update', $product) : route('admin.products.store')"
        :method="$editing ? 'PUT' : 'POST'"
        :cancel="route('admin.products.index')"
        :submit="$editing ? 'Save changes' : 'Create product'"
        files
    >
        <x-admin.image-field name="image" label="Product image" :current="$product->image_url" :required="! $editing"
            hint="JPG, PNG or WebP, up to 10 MB. Shown at 1000 × 565, so a 2000 px wide image looks sharp." />
        <x-admin.field name="name" label="Name" :value="$product->name" required :max="120" placeholder="Tafuri HRMS" />
        <x-admin.field name="short_description" label="Short description" type="textarea" :rows="3" :value="$product->short_description" required :max="300"
            hint="One or two sentences shown under the product name." />
        <div class="grid gap-6 sm:grid-cols-2">
            <x-admin.field name="url" label="Product page URL" type="url" :value="$product->url" placeholder="https://" hint="Optional. Makes the product name a link." />
            <x-admin.field name="slug" label="Slug" :value="$product->slug" placeholder="filled from the name" hint="Used in future product page URLs." />
        </div>

        <x-slot:aside>
            <x-admin.toggle name="is_active" label="Visible on the site" :checked="$product->is_active" />
            <x-admin.toggle name="is_featured" label="Featured on home page" hint="Only featured products appear in the slider." :checked="$product->is_featured" />
        </x-slot:aside>
    </x-admin.form-card>
</x-layouts.admin>
