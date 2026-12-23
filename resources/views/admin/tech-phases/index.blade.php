<x-layouts.admin title="Phase cards" heading="Phase cards" subtitle="The numbered cards under the technology rows (01 Discover & strategy, 02 Design…). The order here sets their numbers.">
    <x-slot:actions>
        <a href="{{ route('admin.technologies.index') }}" class="btn-ghost"><x-icon name="code" class="size-[18px]" /> Technologies</a>
        <a href="{{ route('admin.tech-phases.create') }}" class="btn-primary"><x-icon name="plus" class="size-[18px]" /> Add phase card</a>
    </x-slot:actions>

    @if ($phases->isEmpty())
        <x-admin.empty-state icon="layers" title="No phase cards yet" text="Add a card with its title, tools and what it produces. The cards and their connector lines hide themselves until there is at least one." :href="route('admin.tech-phases.create')" action="Add phase card" />
    @else
        <div class="admin-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="admin-table w-full text-left md:min-w-[760px]">
                    <thead class="border-b border-navy/8 bg-page/60 font-mono text-[11px] tracking-[0.15em] text-muted uppercase">
                        <tr>
                            <th scope="col" class="w-16 py-3 pl-6">#</th>
                            <th scope="col" class="py-3">Phase</th>
                            <th scope="col" class="py-3">Tools</th>
                            <th scope="col" class="py-3">Status</th>
                            <th scope="col" class="py-3 pr-6 text-right"><span class="sr-only">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-navy/6">
                        @foreach ($phases as $phase)
                            <tr class="transition hover:bg-page/50">
                                <td class="py-4 pl-6 font-mono text-sm text-muted">{{ str_pad($phases->firstItem() + $loop->index, 2, '0', STR_PAD_LEFT) }}</td>
                                <td class="py-4">
                                    <a href="{{ route('admin.tech-phases.edit', $phase) }}" class="font-medium hover:text-blue">{{ $phase->title }}</a>
                                    <p class="max-w-[320px] truncate text-sm text-muted">{{ implode(' · ', $phase->produces ?? []) }}</p>
                                </td>
                                <td class="py-4">
                                    <div class="flex gap-1.5">
                                        @forelse ($phase->technologies as $technology)
                                            <span class="grid size-8 place-items-center rounded-lg bg-[#121821]" title="{{ $technology->name }}">
                                                <img src="{{ $technology->icon_url }}" alt="{{ $technology->name }}" loading="lazy" class="size-[18px] object-contain">
                                            </span>
                                        @empty
                                            <span class="text-sm text-muted">None</span>
                                        @endforelse
                                    </div>
                                </td>
                                <td class="py-4"><x-admin.status-toggle type="tech-phases" :model="$phase" /></td>
                                <td class="py-4 pr-6">
                                    <x-admin.row-actions type="tech-phases" :model="$phase" :name="$phase->title"
                                        :first="$phases->onFirstPage() && $loop->first" :last="! $phases->hasMorePages() && $loop->last" />
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        {{ $phases->links('admin.partials.pagination') }}
    @endif
</x-layouts.admin>
