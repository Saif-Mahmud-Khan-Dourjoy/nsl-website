<x-layouts.admin title="Clients" heading="Clients" subtitle="Visible logos scroll in the “Trusted by” strip under the hero, in this order.">
    <x-slot:actions>
        <a href="{{ route('admin.clients.create') }}" class="btn-primary"><x-icon name="plus" class="size-[18px]" /> Add client</a>
    </x-slot:actions>

    @if ($clients->isEmpty())
        <x-admin.empty-state icon="building" title="No clients yet" text="Upload a client logo (SVG or a transparent PNG works best). The logo strip hides itself until there is at least one." :href="route('admin.clients.create')" action="Add client" />
    @else
        <div class="admin-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="admin-table w-full text-left md:min-w-[680px]">
                    <thead class="border-b border-navy/8 bg-page/60 font-mono text-[11px] tracking-[0.15em] text-muted uppercase">
                        <tr>
                            <th scope="col" class="w-16 py-3 pl-6">#</th>
                            <th scope="col" class="py-3">Logo</th>
                            <th scope="col" class="py-3">Client</th>
                            <th scope="col" class="py-3">Status</th>
                            <th scope="col" class="py-3 pr-6 text-right"><span class="sr-only">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-navy/6">
                        @foreach ($clients as $client)
                            <tr class="transition hover:bg-page/50">
                                <td class="py-4 pl-6 font-mono text-sm text-muted">{{ str_pad($clients->firstItem() + $loop->index, 2, '0', STR_PAD_LEFT) }}</td>
                                <td class="py-4">
                                    <span class="flex h-14 w-32 items-center md:w-40 justify-center rounded-xl border border-navy/8 bg-white px-4">
                                        <img src="{{ $client->logo_url }}" alt="" loading="lazy" class="max-h-8 max-w-full object-contain">
                                    </span>
                                </td>
                                <td class="py-4 max-md:basis-[calc(100%-140px)]">
                                    <a href="{{ route('admin.clients.edit', $client) }}" class="font-medium hover:text-blue">{{ $client->name }}</a>
                                    @if ($client->website_url)
                                        <p class="max-w-[260px] truncate text-sm text-muted">{{ preg_replace('#^https?://(www\.)?#', '', $client->website_url) }}</p>
                                    @endif
                                </td>
                                <td class="py-4"><x-admin.status-toggle type="clients" :model="$client" /></td>
                                <td class="py-4 pr-6">
                                    <x-admin.row-actions type="clients" :model="$client" :name="$client->name"
                                        :first="$clients->onFirstPage() && $loop->first" :last="! $clients->hasMorePages() && $loop->last" />
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        {{ $clients->links('admin.partials.pagination') }}
    @endif
</x-layouts.admin>
