@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination" class="mt-6 flex flex-wrap items-center justify-between gap-4">
        <p class="text-sm text-muted">
            Showing <span class="font-medium text-navy">{{ $paginator->firstItem() }}</span>–<span class="font-medium text-navy">{{ $paginator->lastItem() }}</span>
            of <span class="font-medium text-navy">{{ $paginator->total() }}</span>
        </p>
        <ul class="flex items-center gap-1">
            <li>
                @if ($paginator->onFirstPage())
                    <span class="icon-btn opacity-30" aria-disabled="true"><x-icon name="arrow-left" class="size-4" /></span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="icon-btn"><x-icon name="arrow-left" class="size-4" /><span class="sr-only">Previous page</span></a>
                @endif
            </li>
            @foreach ($elements as $element)
                @if (is_string($element))
                    <li><span class="px-2 text-muted">{{ $element }}</span></li>
                @endif
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        <li>
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page" class="grid size-9 place-items-center rounded-full bg-navy text-sm font-medium text-white">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="grid size-9 place-items-center rounded-full text-sm text-navy/70 transition hover:bg-white hover:text-navy">{{ $page }}</a>
                            @endif
                        </li>
                    @endforeach
                @endif
            @endforeach
            <li>
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="icon-btn"><x-icon name="arrow-right" class="size-4" /><span class="sr-only">Next page</span></a>
                @else
                    <span class="icon-btn opacity-30" aria-disabled="true"><x-icon name="arrow-right" class="size-4" /></span>
                @endif
            </li>
        </ul>
    </nav>
@endif
