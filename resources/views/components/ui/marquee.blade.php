<div x-data x-init="$nextTick(() => {
    const content = $refs.content;
    const item = $refs.item;
    const clone = item.cloneNode(true);
    content.appendChild(clone);
});" class="relative w-full bg-linear-to-bl from-card to-secondary/50 rounded-lg">
    <div
        class="relative w-full py-4 overflow-hidden text-lg tracking-wide text-white uppercase max-w-7xl mx-auto sm:text-xs md:text-sm lg:text-base xl:text-lg">

        <!-- Fading edges -->
        <div class="absolute left-0 z-20 w-40 h-full bg-linear-to-r from-gray-900 to-transparent"></div>
        <div class="absolute right-0 z-20 w-40 h-full bg-linear-to-l from-gray-900 to-transparent"></div>

        <!-- Scrolling content -->
        <div x-ref="content" class="flex animate-marquee whitespace-nowrap">

            <div x-ref="item" class="flex items-center justify-around shrink-0 w-full gap-8 py-2">

                <!-- Lucide Icons -->
                <i data-lucide="activity" class="size-24 text-yellow-400"></i>
                <i data-lucide="zap" class="size-24 text-blue-400"></i>
                <i data-lucide="globe-2" class="size-24 text-green-400"></i>
                <i data-lucide="code-2" class="size-24 text-pink-400"></i>
                <i data-lucide="server" class="size-24 text-purple-400"></i>
                <i data-lucide="cpu" class="size-24 text-red-400"></i>

                <!-- Your Brand SVGs -->
                <svg class="h-8 fill-current text-white opacity-80 hover:opacity-100 transition" ...></svg>
                <svg class="h-8 fill-current text-gray-300 opacity-80 hover:opacity-100 transition" ...></svg>
            </div>
        </div>
    </div>
</div>
