<x-layouts.admin title="Products" heading="Products" subtitle="Featured, visible products appear in the “Our Selected Products” slider, in this order.">
    <x-slot:actions>
        <a href="{{ route('admin.products.create') }}" class="btn-primary"><x-icon name="plus" class="size-[18px]" /> Add product</a>
    </x-slot:actions>

    @if ($products->isEmpty())
        <x-admin.empty-state icon="box" title="No products yet" text="Add your first product with an image and a short description. It will appear in the home page slider." :href="route('admin.products.create')" action="Add product" />
    @else
        <div class="admin-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="admin-table w-full text-left md:min-w-[720px]">
                    <thead class="border-b border-navy/8 bg-page/60 font-mono text-[11px] tracking-[0.15em] text-muted uppercase">
                        <tr>
                            <th scope="col" class="w-16 py-3 pl-6">#</th>
                            <th scope="col" class="py-3">Product</th>
                            <th scope="col" class="py-3">Featured</th>
                            <th scope="col" class="py-3">Status</th>
                            <th scope="col" class="py-3 pr-6 text-right"><span class="sr-only">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-navy/6">
                        @foreach ($products as $product)
                            <tr class="transition hover:bg-page/50">
                                <td class="py-4 pl-6 font-mono text-sm text-muted">{{ str_pad($products->firstItem() + $loop->index, 2, '0', STR_PAD_LEFT) }}</td>
                                <td class="py-4 max-md:basis-full">
                                    <div class="flex items-center gap-4">
                                        <img src="{{ $product->image_url }}" alt="" width="96" height="54" loading="lazy" class="h-[54px] w-24 shrink-0 rounded-xl bg-page object-cover">
                                        <div class="min-w-0">
                                            <a href="{{ route('admin.products.edit', $product) }}" class="font-medium hover:text-blue">{{ $product->name }}</a>
                                            <p class="line-clamp-1 max-w-[420px] text-sm text-muted">{{ $product->short_description }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-4">
                                    @if ($product->is_featured)
                                        <span class="badge bg-blue/10 text-blue">Featured</span>
                                    @else
                                        <span class="badge bg-page text-navy/50">Not featured</span>
                                    @endif
                                </td>
                                <td class="py-4"><x-admin.status-toggle type="products" :model="$product" /></td>
                                <td class="py-4 pr-6">
                                    <x-admin.row-actions type="products" :model="$product" :name="$product->name"
                                        :first="$products->onFirstPage() && $loop->first" :last="! $products->hasMorePages() && $loop->last" />
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        {{ $products->links('admin.partials.pagination') }}
    @endif
</x-layouts.admin>
