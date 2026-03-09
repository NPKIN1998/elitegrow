@extends('errors::minimal')

@section('title', __('Page Expired'))
@section('code', '419')

@section('message')
    <div x-data="{ darkMode: window.matchMedia('(prefers-color-scheme: dark)').matches }" :class="darkMode ? 'dark' : ''"
        class="min-h-screen flex flex-col items-center justify-center bg-gradient-to-br from-slate-100 via-white to-slate-200 dark:from-slate-900 dark:via-slate-800 dark:to-slate-900 text-center px-6 transition-colors duration-500">
        <!-- Background decoration -->
        <div class="absolute inset-0 bg-grid-slate-300/[0.05] dark:bg-grid-slate-700/[0.05]"></div>

        <!-- Content -->
        <div class="relative z-10 max-w-md">
            <!-- Animated Icon -->
            <div class="flex justify-center mb-6">
                <div
                    class="w-20 h-20 flex items-center justify-center bg-gradient-to-br from-red-500 to-rose-600 text-white text-4xl font-bold rounded-full shadow-lg animate-bounce">
                    419
                </div>
            </div>

            <!-- Title -->
            <h1 class="text-2xl sm:text-3xl font-bold text-slate-800 dark:text-slate-100 mb-2">
                {{ __('Session Expired') }}
            </h1>

            <!-- Message -->
            <p class="text-slate-600 dark:text-slate-400 mb-6 leading-relaxed">
                Your session has expired due to inactivity or an invalid token. Please refresh the page or log in again to
                continue.
            </p>

            <!-- Action buttons -->
            <div class="flex flex-col sm:flex-row items-center justify-center gap-3">
                <button @click="window.location.reload()"
                    class="w-full sm:w-auto px-5 py-2.5 bg-gradient-to-r from-blue-600 to-indigo-600 text-white font-semibold rounded-xl shadow-md hover:shadow-lg hover:scale-[1.02] active:scale-95 transition-transform">
                    🔄 Refresh Page
                </button>

                <a href="{{ url('/') }}"
                    class="w-full sm:w-auto px-5 py-2.5 border border-slate-300 dark:border-slate-600 text-slate-700 dark:text-slate-300 rounded-xl hover:bg-slate-100 dark:hover:bg-slate-700 transition-all">
                    ⬅️ Go Home
                </a>
            </div>

            <!-- Theme toggle -->
            <div class="mt-10 flex justify-center">
                <button @click="darkMode = !darkMode"
                    class="text-sm text-slate-500 dark:text-slate-400 hover:text-blue-600 dark:hover:text-yellow-400 transition">
                    Toggle <span x-text="darkMode ? 'Light' : 'Dark'"></span> Mode
                </button>
            </div>
        </div>
    </div>
@endsection
