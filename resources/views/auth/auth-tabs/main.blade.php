<x-guest-layout>
    <div x-data="{ activeTab: window.location.pathname.includes('register') ? 'register' : 'login' }" class="w-full max-w-md mx-auto">

        <!-- 🌟 Tab Headers -->
        <div class="flex justify-center border-b border-gray-200 dark:border-slate-700 bg-gray-50">
            <button @click="activeTab = 'login'; window.history.pushState({}, '', '/login')"
                :class="activeTab === 'login'
                    ?
                    'border-b-2 border-blue-600 text-blue-600 font-semibold dark:text-yellow-400 dark:border-yellow-400' :
                    'text-gray-500 hover:text-blue-500 dark:hover:text-yellow-300'"
                class="flex-1 py-3 text-center text-sm sm:text-base transition-all duration-300">
                {{ __('Sign In') }}
            </button>

            <button @click="activeTab = 'register'; window.history.pushState({}, '', '/register')"
                :class="activeTab === 'register'
                    ?
                    'border-b-2 border-blue-600 text-blue-600 font-semibold dark:text-yellow-400 dark:border-yellow-400' :
                    'text-gray-500 hover:text-blue-500 dark:hover:text-yellow-300'"
                class="flex-1 py-3 text-center text-sm sm:text-base transition-all duration-300">
                {{ __('Sign Up') }}
            </button>
        </div>
        <!-- Sign In Form -->
        <div x-show="activeTab === 'login'" x-data="{ showPassword: false }" x-transition>
            @include('auth.auth-tabs.login')
        </div>

        <!-- Sign Up Form -->
        <div x-show="activeTab === 'register'" x-transition>
            @include('auth.auth-tabs.register')
        </div>
    </div>
</x-guest-layout>
