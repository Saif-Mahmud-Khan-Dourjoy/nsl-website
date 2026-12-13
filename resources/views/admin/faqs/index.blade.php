<x-layouts.admin title="FAQs" heading="FAQs" subtitle="Visible questions appear in the “Frequently Asked Questions” accordion, in this order.">
    <x-slot:actions>
        <a href="{{ route('admin.faqs.create') }}" class="btn-primary"><x-icon name="plus" class="size-[18px]" /> Add FAQ</a>
    </x-slot:actions>

    @if ($faqs->isEmpty())
        <x-admin.empty-state icon="help" title="No FAQs yet" text="Add the questions clients ask most. The FAQ section hides itself until there is one." :href="route('admin.faqs.create')" action="Add FAQ" />
    @else
        <div class="admin-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="admin-table w-full text-left md:min-w-[680px]">
                    <thead class="border-b border-navy/8 bg-page/60 font-mono text-[11px] tracking-[0.15em] text-muted uppercase">
                        <tr>
                            <th scope="col" class="w-16 py-3 pl-6">#</th>
                            <th scope="col" class="py-3">Question</th>
                            <th scope="col" class="py-3">Status</th>
                            <th scope="col" class="py-3 pr-6 text-right"><span class="sr-only">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-navy/6">
                        @foreach ($faqs as $faq)
                            <tr class="transition hover:bg-page/50">
                                <td class="py-4 pl-6 align-top font-mono text-sm text-muted">{{ str_pad($faqs->firstItem() + $loop->index, 2, '0', STR_PAD_LEFT) }}</td>
                                <td class="max-w-[560px] py-4 align-top max-md:basis-full">
                                    <a href="{{ route('admin.faqs.edit', $faq) }}" class="font-medium hover:text-blue">{{ $faq->question }}</a>
                                    <p class="mt-1 line-clamp-1 text-sm text-muted">{{ $faq->answer }}</p>
                                </td>
                                <td class="py-4 align-top"><x-admin.status-toggle type="faqs" :model="$faq" /></td>
                                <td class="py-4 pr-6 align-top">
                                    <x-admin.row-actions type="faqs" :model="$faq" :name="Str::limit($faq->question, 60)"
                                        :first="$faqs->onFirstPage() && $loop->first" :last="! $faqs->hasMorePages() && $loop->last" />
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        {{ $faqs->links('admin.partials.pagination') }}
    @endif
</x-layouts.admin>
