<!-- Toast Container -->
<div x-data="toastManager()" @notify.window="add($event.detail)"
    class="fixed top-20 right-4 z-50 flex flex-col gap-3 w-80 max-w-[calc(100vw-2rem)]">

    <template x-for="toast in toasts" :key="toast.id">
        <div x-show="toast.visible" x-transition.duration.300ms @mouseenter="pause(toast.id)"
            @mouseleave="resume(toast.id)"
            class="relative pointer-events-auto w-80 max-w-full flex items-start gap-3 p-4 border rounded-lg shadow-lg overflow-hidden"
            :class="toastClass(toast.type)">

            <!-- Lucide Icon -->
            <div class="shrink-0">
                <i :data-lucide="iconName(toast.type)" :class="iconClass(toast.type)" class="h-5 w-5 mt-1"></i>
            </div>

            <!-- Content -->
            <div class="flex-1">
                <h3 x-text="toast.title" class="text-sm font-semibold"></h3>
                <p x-text="toast.message" class="text-sm mt-0.5"></p>
            </div>

            <!-- Close Button -->
            <button @click="remove(toast.id)" class="text-gray-400 hover:text-gray-600">
                <i data-lucide="x" class="h-5 w-5"></i>
            </button>

            <!-- Progress Bar -->
            <div class="absolute bottom-0 left-0 h-1 w-full bg-black/10">
                <div class="h-full transition-all duration-100 ease-linear" :class="progressBarClass(toast.type)"
                    :style="'width: ' + (toast.progress || 100) + '%'"></div>
            </div>
        </div>
    </template>
</div>