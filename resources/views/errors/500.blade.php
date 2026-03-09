@extends('errors::minimal')

@section('title', __('Server Error'))
@section('code', '500')

@section('message')
    <div 
        x-data="{ darkMode: window.matchMedia('(prefers-color-scheme: dark)').matches }" 
        :class="darkMode ? 'dark' : ''"
        class="relative min-h-screen flex flex-col items-center justify-center overflow-hidden
               bg-gradient-to-br from-slate-100 via-white to-slate-200 
               dark:from-slate-900 dark:via-slate-800 dark:to-slate-900 
               text-center px-6 transition-colors duration-700 ease-in-out">

        <!-- Subtle grid background -->
        <div class="absolute inset-0 bg-grid-slate-300/[0.05] dark:bg-grid-slate-700/[0.05]"></div>

        <!-- Floating glow effect -->
        <div class="absolute -top-20 -left-20 w-72 h-72 bg-blue-500/30 rounded-full blur-3xl animate-pulse"></div>
        <div class="absolute -bottom-20 -right-20 w-72 h-72 bg-yellow-400/30 rounded-full blur-3xl animate-pulse"></div>

        <!-- Main content -->
        <div class="relative z-10 max-w-md backdrop-blur-sm p-8 rounded-2xl shadow-2xl
                    bg-white/70 dark:bg-slate-800/60 border border-slate-200/50 dark:border-slate-700/50">

            <!-- Animated error icon -->
            <div class="flex justify-center mb-6">
                <div 
                    class="w-24 h-24 flex items-center justify-center 
                           bg-gradient-to-br from-rose-600 to-red-500 
                           text-white text-4xl font-extrabold rounded-full shadow-lg animate-bounce">
                    500
                </div>
            </div>

            <!-- Title -->
            <h1 class="text-3xl font-bold text-slate-800 dark:text-white mb-3">
                {{ __('Server Error') }}
            </h1>

            <!-- Description -->
            <p class="text-slate-600 dark:text-slate-300 mb-8 leading-relaxed">
                Something went wrong on our end. Your session may have expired or a system error occurred.  
                Please refresh the page or return home.
            </p>

            <!-- Buttons -->
            <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
                <button 
                    @click="window.location.reload()" 
                    class="w-full sm:w-auto px-6 py-3 
                           bg-gradient-to-r from-blue-600 to-indigo-600 
                           text-white font-semibold rounded-xl 
                           shadow-md hover:shadow-lg hover:scale-[1.03] active:scale-95 
                           transition-all duration-200">
                    🔄 Refresh Page
                </button>

                <a href="{{ url('/') }}"
                   class="w-full sm:w-auto px-6 py-3 border border-slate-300 dark:border-slate-600 
                          text-slate-700 dark:text-slate-300 rounded-xl 
                          hover:bg-slate-100 dark:hover:bg-slate-700 transition-all">
                    ⬅️ Go Home
                </a>
            </div>

            <!-- Theme toggle -->
            <div class="mt-8">
                <button 
                    @click="darkMode = !darkMode"
                    class="text-sm text-slate-500 dark:text-slate-400 hover:text-blue-600 dark:hover:text-yellow-400 transition">
                    Toggle <span x-text="darkMode ? 'Light' : 'Dark'"></span> Mode 🌗
                </button>
            </div>
        </div>

        <!-- Footer credit -->
        <footer class="absolute bottom-4 text-xs text-slate-400 dark:text-slate-500">
            © {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
        </footer>
    </div>
@endsection

