<x-guest-layout>
    <div x-data="{ activeTab: window.location.pathname.includes('register') ? 'register' : 'login' }"
        class="w-full max-w-md mx-auto">

        <!-- ✨ Modern Pill‑Shaped Tabs -->
        <div class="flex gap-1 p-1 rounded-2xl bg-muted/40 backdrop-blur mb-6">
            <button @click="activeTab = 'login'; window.history.pushState({}, '', '/login')" :class="activeTab === 'login'
                    ? 'bg-card text-primary shadow-sm font-semibold'
                    : 'text-muted-foreground hover:text-foreground'"
                class="flex-1 py-2.5 text-sm sm:text-base font-medium rounded-xl transition-all duration-300">
                Sign In
            </button>
            <button @click="activeTab = 'register'; window.history.pushState({}, '', '/register')" :class="activeTab === 'register'
                    ? 'bg-card text-primary shadow-sm font-semibold'
                    : 'text-muted-foreground hover:text-foreground'"
                class="flex-1 py-2.5 text-sm sm:text-base font-medium rounded-xl transition-all duration-300">
                Sign Up
            </button>
        </div>

        <!-- 🔐 Sign In Form -->
        <div x-show="activeTab === 'login'" x-data="{ showPassword: false }" x-transition.opacity.duration.200ms
            class="bg-card/80 backdrop-blur border border-border rounded-2xl p-6 sm:p-8 shadow-lg">
            @include('auth.auth-tabs.login')
        </div>

        <!-- 🚀 Sign Up Form -->
        <div x-show="activeTab === 'register'" x-transition.opacity.duration.200ms
            class="bg-card/80 backdrop-blur border border-border rounded-2xl p-6 sm:p-8 shadow-lg">
            @include('auth.auth-tabs.register')
        </div>
    </div>
</x-guest-layout>