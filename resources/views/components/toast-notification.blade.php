<div x-data="toastManager()" class="fixed top-5 right-5 z-9999 flex flex-col space-y-3 w-80" aria-live="polite"
    aria-atomic="true">
    <template x-for="toast in toasts" :key="toast.id">
        <div x-show="toast.visible" x-transition:enter="transform ease-out duration-300 transition"
            x-transition:enter-start="translate-x-full opacity-0" x-transition:enter-end="translate-x-0 opacity-100"
            x-transition:leave="transform ease-in duration-300 transition"
            x-transition:leave-start="translate-x-0 opacity-100" x-transition:leave-end="translate-x-full opacity-0"
            @mouseenter="pause(toast.id)" @mouseleave="resume(toast.id)"
            :class="`flex items-start p-4 rounded-xl border shadow-sm ${toastClass(toast.type)}`">
            <!-- Icon -->
            <div class="shrink-0 mr-3">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-6 h-6"
                    :class="iconClass(toast.type)">
                    <path :d="iconPath(toast.type)" />
                </svg>
            </div>

            <!-- Text -->
            <div class="flex-1">
                <p class="font-semibold" x-text="toast.title"></p>
                <p class="text-sm mt-1" x-text="toast.message"></p>
            </div>

            <!-- Close -->
            <button @click="remove(toast.id)" class="ml-3 text-gray-400 hover:text-gray-700 focus:outline-none">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </template>
</div>
