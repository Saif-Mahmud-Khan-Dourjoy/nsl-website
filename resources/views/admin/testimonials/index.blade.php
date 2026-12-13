<x-layouts.admin title="Testimonials" heading="Testimonials" subtitle="Visible stories appear in the “Client Success Stories” slider, in this order.">
    <x-slot:actions>
        <a href="{{ route('admin.testimonials.create') }}" class="btn-primary"><x-icon name="plus" class="size-[18px]" /> Add testimonial</a>
    </x-slot:actions>

    @if ($testimonials->isEmpty())
        <x-admin.empty-state icon="quote" title="No testimonials yet" text="Add a client quote, with an optional photo and video link. The stories section hides itself until there is one." :href="route('admin.testimonials.create')" action="Add testimonial" />
    @else
        <div class="admin-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="admin-table w-full text-left md:min-w-[760px]">
                    <thead class="border-b border-navy/8 bg-page/60 font-mono text-[11px] tracking-[0.15em] text-muted uppercase">
                        <tr>
                            <th scope="col" class="w-16 py-3 pl-6">#</th>
                            <th scope="col" class="py-3">Person</th>
                            <th scope="col" class="py-3">Quote</th>
                            <th scope="col" class="py-3">Status</th>
                            <th scope="col" class="py-3 pr-6 text-right"><span class="sr-only">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-navy/6">
                        @foreach ($testimonials as $t)
                            <tr class="transition hover:bg-page/50">
                                <td class="py-4 pl-6 align-top font-mono text-sm text-muted">{{ str_pad($testimonials->firstItem() + $loop->index, 2, '0', STR_PAD_LEFT) }}</td>
                                <td class="py-4 align-top max-md:basis-full">
                                    <div class="flex items-center gap-3">
                                        @if ($t->photo_url)
                                            <img src="{{ $t->photo_url }}" alt="" width="44" height="44" loading="lazy" class="size-11 shrink-0 rounded-full object-cover">
                                        @else
                                            <span class="grid size-11 shrink-0 place-items-center rounded-full bg-navy font-semibold text-lime" aria-hidden="true">{{ mb_substr($t->person_name, 0, 1) }}</span>
                                        @endif
                                        <div class="min-w-0">
                                            <a href="{{ route('admin.testimonials.edit', $t) }}" class="font-medium hover:text-blue">{{ $t->person_name }}</a>
                                            <p class="text-sm text-muted">{{ $t->designation }}, {{ $t->company }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="max-w-[360px] py-4 align-top max-md:basis-full">
                                    <p class="line-clamp-2 text-sm text-navy/75">“{{ $t->quote }}”</p>
                                    <div class="mt-2 flex flex-wrap gap-1.5">
                                        @if ($t->is_placeholder)
                                            <span class="badge bg-amber-50 text-amber-700" title="Sample content. Replace before launch.">Placeholder</span>
                                        @endif
                                        @if ($t->video_url)
                                            <span class="badge bg-violet/10 text-violet"><x-icon name="play" class="size-3" /> Video</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="py-4 align-top"><x-admin.status-toggle type="testimonials" :model="$t" /></td>
                                <td class="py-4 pr-6 align-top">
                                    <x-admin.row-actions type="testimonials" :model="$t" :name="'testimonial from '.$t->person_name"
                                        :first="$testimonials->onFirstPage() && $loop->first" :last="! $testimonials->hasMorePages() && $loop->last" />
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        {{ $testimonials->links('admin.partials.pagination') }}
    @endif
</x-layouts.admin>
