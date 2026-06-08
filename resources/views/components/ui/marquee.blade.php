<div x-data x-init="$nextTick(() => {
    const content = $refs.content;
    const item = $refs.item;
    const clone = item.cloneNode(true);
    content.appendChild(clone);
})" class="relative w-full bg-card/60 backdrop-blur border border-border rounded-2xl overflow-hidden shadow-sm">
    <div class="relative w-full py-6 sm:py-8 max-w-7xl mx-auto">

        {{-- Fading edges – using theme background for seamless blend --}}
        <div
            class="absolute left-0 top-0 bottom-0 z-20 w-16 sm:w-24 bg-linear-to-r from-card/60 to-transparent pointer-events-none">
        </div>
        <div
            class="absolute right-0 top-0 bottom-0 z-20 w-16 sm:w-24 bg-linear-to-l from-card/60 to-transparent pointer-events-none">
        </div>

        {{-- Scrolling content --}}
        <div x-ref="content" class="flex animate-marquee whitespace-nowrap">
            <div x-ref="item" class="flex items-center justify-around shrink-0 gap-8 sm:gap-12 lg:gap-16 px-8 sm:px-12">

                {{-- Icon set 1 – using theme colours --}}
                <i data-lucide="activity" class="w-8 h-8 sm:w-10 sm:h-10 lg:w-12 lg:h-12 text-primary"></i>
                <i data-lucide="zap" class="w-8 h-8 sm:w-10 sm:h-10 lg:w-12 lg:h-12 text-secondary"></i>
                <i data-lucide="globe-2" class="w-8 h-8 sm:w-10 sm:h-10 lg:w-12 lg:h-12 text-accent"></i>
                <i data-lucide="code-2" class="w-8 h-8 sm:w-10 sm:h-10 lg:w-12 lg:h-12 text-chart-4"></i>
                <i data-lucide="server" class="w-8 h-8 sm:w-10 sm:h-10 lg:w-12 lg:h-12 text-chart-3"></i>
                <i data-lucide="cpu" class="w-8 h-8 sm:w-10 sm:h-10 lg:w-12 lg:h-12 text-chart-1"></i>

            </div>
        </div>
    </div>
</div>