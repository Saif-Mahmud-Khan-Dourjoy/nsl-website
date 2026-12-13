@php $editing = $testimonial->exists; @endphp
<x-layouts.admin :title="$editing ? 'Edit testimonial' : 'Add testimonial'" :heading="$editing ? $testimonial->person_name : 'Add testimonial'">
    <x-slot:breadcrumb><a href="{{ route('admin.testimonials.index') }}" class="hover:text-navy">Testimonials</a> / {{ $editing ? 'Edit' : 'New' }}</x-slot:breadcrumb>

    <x-admin.form-card
        :action="$editing ? route('admin.testimonials.update', $testimonial) : route('admin.testimonials.store')"
        :method="$editing ? 'PUT' : 'POST'"
        :cancel="route('admin.testimonials.index')"
        :submit="$editing ? 'Save changes' : 'Create testimonial'"
        files
    >
        <x-admin.field name="company_label" label="Card label" :value="$testimonial->company_label" required :max="60" placeholder="ACME LOGISTICS"
            hint="Short heading at the top of the card, usually the company name. Shown in capitals." />
        <x-admin.field name="quote" label="Quote" type="textarea" :rows="5" :value="$testimonial->quote" required :max="600" />
        <div class="grid gap-6 sm:grid-cols-2">
            <x-admin.field name="person_name" label="Person’s name" :value="$testimonial->person_name" required :max="120" />
            <x-admin.field name="designation" label="Designation" :value="$testimonial->designation" required :max="120" placeholder="Head of Operations" />
            <x-admin.field name="company" label="Company" :value="$testimonial->company" required :max="120" />
            <x-admin.field name="location" label="Location" :value="$testimonial->location" :max="120" placeholder="Dhaka, Bangladesh" />
        </div>
        <x-admin.field name="video_url" label="Video link" type="url" :value="$testimonial->video_url" placeholder="https://www.youtube.com/watch?v=…"
            hint="Optional. A YouTube or Vimeo link adds a “Watch video” button that plays in a pop-up." />

        <x-slot:aside>
            <x-admin.image-field name="photo" label="Photo" :current="$testimonial->photo_url" aspect="aspect-[4/5]" removable
                hint="Optional portrait. JPG, PNG or WebP, up to 2 MB. Without a photo the card shows the quote only." />
            <x-admin.toggle name="is_active" label="Visible on the site" :checked="$testimonial->is_active" />
            <x-admin.toggle name="is_placeholder" label="Placeholder content" hint="Flags sample content on the dashboard until it is replaced." :checked="$testimonial->is_placeholder" />
        </x-slot:aside>
    </x-admin.form-card>
</x-layouts.admin>
