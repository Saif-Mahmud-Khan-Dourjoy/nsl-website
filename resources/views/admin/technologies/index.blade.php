@php use App\Models\Technology; @endphp
<x-layouts.admin title="Technologies" heading="Technologies" subtitle="Icons in the two scrolling rows of the “Stack coverage” section, in this order. Phase cards pick their tools from this list too.">
    <x-slot:actions>
        <a href="{{ route('admin.tech-phases.index') }}" class="btn-ghost"><x-icon name="layers" class="size-[18px]" /> Phase cards</a>
        <a href="{{ route('admin.technologies.create') }}" class="btn-primary"><x-icon name="plus" class="size-[18px]" /> Add technology</a>
    </x-slot:actions>

    {{-- Section copy: the pill and the paragraph under the heading on the site --}}
    <form method="POST" action="{{ route('admin.technologies.section') }}" novalidate class="admin-card mb-6 p-6 sm:p-8">
        @csrf
        @method('PUT')
        <div class="flex flex-wrap items-baseline justify-between gap-2">
            <h2 class="font-medium">Section text</h2>
            <p class="text-sm text-muted">Shown above the icon rows. Update the number in the paragraph when you add or remove technologies.</p>
        </div>
        <div class="mt-5 grid gap-6 lg:grid-cols-[260px_minmax(0,1fr)]">
            <x-admin.field name="section_label" label="Label" :value="$section['label']" required :max="40" hint="The small pill above the heading." />
            <x-admin.field name="section_text" label="Paragraph" type="textarea" :rows="3" required :max="300" :value="$section['text']" />
        </div>
        <div class="mt-5 flex justify-end">
            <button type="submit" class="btn-primary">Save text</button>
        </div>
    </form>

    @if ($technologies->isEmpty())
        <x-admin.empty-state icon="code" title="No technologies yet" text="Add a technology with its icon (an SVG works best). The scrolling rows hide themselves until they have at least one." :href="route('admin.technologies.create')" action="Add technology" />
    @else
        <div class="admin-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="admin-table w-full text-left md:min-w-[720px]">
                    <thead class="border-b border-navy/8 bg-page/60 font-mono text-[11px] tracking-[0.15em] text-muted uppercase">
                        <tr>
                            <th scope="col" class="w-16 py-3 pl-6">#</th>
                            <th scope="col" class="py-3">Icon</th>
                            <th scope="col" class="py-3">Technology</th>
                            <th scope="col" class="py-3">Shown in</th>
                            <th scope="col" class="py-3">Status</th>
                            <th scope="col" class="py-3 pr-6 text-right"><span class="sr-only">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-navy/6">
                        @foreach ($technologies as $technology)
                            <tr class="transition hover:bg-page/50">
                                <td class="py-4 pl-6 font-mono text-sm text-muted">{{ str_pad($technologies->firstItem() + $loop->index, 2, '0', STR_PAD_LEFT) }}</td>
                                <td class="py-4">
                                    <span class="grid size-14 place-items-center rounded-2xl border border-[#1C2430] bg-[#121821]">
                                        <img src="{{ $technology->icon_url }}" alt="" loading="lazy" class="size-7 object-contain">
                                    </span>
                                </td>
                                <td class="py-4">
                                    <a href="{{ route('admin.technologies.edit', $technology) }}" class="font-medium hover:text-blue">{{ $technology->name }}</a>
                                </td>
                                <td class="py-4 text-sm text-muted">
                                    {{ $technology->row ? ($technology->row === 1 ? 'Top row' : 'Bottom row') : 'No row' }}
                                    @if ($technology->phases_count)
                                        · {{ $technology->phases_count }} {{ Str::plural('phase card', $technology->phases_count) }}
                                    @endif
                                </td>
                                <td class="py-4"><x-admin.status-toggle type="technologies" :model="$technology" /></td>
                                <td class="py-4 pr-6">
                                    <x-admin.row-actions type="technologies" :model="$technology" :name="$technology->name"
                                        :first="$technologies->onFirstPage() && $loop->first" :last="! $technologies->hasMorePages() && $loop->last" />
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        {{ $technologies->links('admin.partials.pagination') }}
    @endif
</x-layouts.admin>
