@if ($paginator->hasPages())
    <nav role="navigation" aria-label="{{ __('Pagination Navigation') }}"
        class="flex items-center justify-between text-foreground">
        {{-- Mobile pagination --}}
        <div class="flex justify-between flex-1 sm:hidden">
            {{-- Previous --}}
            @if ($paginator->onFirstPage())
                <span
                    class="inline-flex items-center px-4 py-2 text-sm font-medium bg-card text-muted-foreground border border-border rounded-md cursor-not-allowed">
                    <i data-lucide="chevron-left" class="w-4 h-4 mr-1"></i>
                    {!! __('pagination.previous') !!}
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}"
                    class="inline-flex items-center px-4 py-2 text-sm font-medium bg-card text-primary border border-border rounded-md hover:bg-accent hover:text-accent-foreground transition">
                    <i data-lucide="chevron-left" class="w-4 h-4 mr-1"></i>
                    {!! __('pagination.previous') !!}
                </a>
            @endif

            {{-- Next --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}"
                    class="inline-flex items-center px-4 py-2 text-sm font-medium bg-card text-primary border border-border rounded-md hover:bg-accent hover:text-accent-foreground transition">
                    {!! __('pagination.next') !!}
                    <i data-lucide="chevron-right" class="w-4 h-4 ml-1"></i>
                </a>
            @else
                <span
                    class="inline-flex items-center px-4 py-2 text-sm font-medium bg-card text-muted-foreground border border-border rounded-md cursor-not-allowed">
                    {!! __('pagination.next') !!}
                    <i data-lucide="chevron-right" class="w-4 h-4 ml-1"></i>
                </span>
            @endif
        </div>

        {{-- Desktop pagination --}}
        <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between">
            <div>
                <p class="text-sm text-muted-foreground">
                    {!! __('Showing') !!}
                    @if ($paginator->firstItem())
                        <span class="font-medium text-foreground">{{ $paginator->firstItem() }}</span>
                        {!! __('to') !!}
                        <span class="font-medium text-foreground">{{ $paginator->lastItem() }}</span>
                    @else
                        {{ $paginator->count() }}
                    @endif
                    {!! __('of') !!}
                    <span class="font-medium text-foreground">{{ $paginator->total() }}</span>
                    {!! __('results') !!}
                </p>
            </div>

            <div>
                <span class="inline-flex shadow-sm rounded-md overflow-hidden border border-border">
                    {{-- Previous Page --}}
                    @if ($paginator->onFirstPage())
                        <span
                            class="inline-flex items-center px-3 py-2 text-sm bg-card text-muted-foreground cursor-not-allowed">
                            <i data-lucide="chevron-left" class="w-4 h-4"></i>
                        </span>
                    @else
                        <a href="{{ $paginator->previousPageUrl() }}"
                            class="inline-flex items-center px-3 py-2 text-sm bg-card text-primary hover:bg-accent hover:text-accent-foreground transition">
                            <i data-lucide="chevron-left" class="w-4 h-4"></i>
                        </a>
                    @endif

                    {{-- Page Numbers --}}
                    @foreach ($elements as $element)
                        @if (is_string($element))
                            <span
                                class="inline-flex items-center px-4 py-2 text-sm bg-card text-muted-foreground cursor-default">
                                {{ $element }}
                            </span>
                        @endif

                        @if (is_array($element))
                            @foreach ($element as $page => $url)
                                @if ($page == $paginator->currentPage())
                                    <span
                                        class="inline-flex items-center px-4 py-2 text-sm font-semibold bg-primary text-primary-foreground">
                                        {{ $page }}
                                    </span>
                                @else
                                    <a href="{{ $url }}"
                                        class="inline-flex items-center px-4 py-2 text-sm bg-card text-foreground hover:bg-accent hover:text-accent-foreground transition">
                                        {{ $page }}
                                    </a>
                                @endif
                            @endforeach
                        @endif
                    @endforeach

                    {{-- Next Page --}}
                    @if ($paginator->hasMorePages())
                        <a href="{{ $paginator->nextPageUrl() }}"
                            class="inline-flex items-center px-3 py-2 text-sm bg-card text-primary hover:bg-accent hover:text-accent-foreground transition">
                            <i data-lucide="chevron-right" class="w-4 h-4"></i>
                        </a>
                    @else
                        <span
                            class="inline-flex items-center px-3 py-2 text-sm bg-card text-muted-foreground cursor-not-allowed">
                            <i data-lucide="chevron-right" class="w-4 h-4"></i>
                        </span>
                    @endif
                </span>
            </div>
        </div>
    </nav>
@endif
