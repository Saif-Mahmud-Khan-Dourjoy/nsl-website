@php $editing = $faq->exists; @endphp
<x-layouts.admin :title="$editing ? 'Edit FAQ' : 'Add FAQ'" :heading="$editing ? 'Edit FAQ' : 'Add FAQ'">
    <x-slot:breadcrumb><a href="{{ route('admin.faqs.index') }}" class="hover:text-navy">FAQs</a> / {{ $editing ? 'Edit' : 'New' }}</x-slot:breadcrumb>

    <x-admin.form-card
        :action="$editing ? route('admin.faqs.update', $faq) : route('admin.faqs.store')"
        :method="$editing ? 'PUT' : 'POST'"
        :cancel="route('admin.faqs.index')"
        :submit="$editing ? 'Save changes' : 'Create FAQ'"
    >
        <x-admin.field name="question" label="Question" :value="$faq->question" required :max="255" />
        <x-admin.field name="answer" label="Answer" type="textarea" :rows="8" :value="$faq->answer" required :max="5000"
            hint="Plain text, shown as a single paragraph." />

        <x-slot:aside>
            <x-admin.toggle name="is_active" label="Visible on the site" :checked="$faq->is_active" />
        </x-slot:aside>
    </x-admin.form-card>
</x-layouts.admin>
