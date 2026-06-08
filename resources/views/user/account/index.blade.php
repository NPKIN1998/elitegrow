<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-background via-background to-primary/5 px-4 py-6 sm:px-6 lg:px-8">
        <div class="max-w-lg mx-auto space-y-6">

            {{-- ===================== HERO / PROFILE CARD ===================== --}}
            <div
                class="relative overflow-hidden rounded-2xl bg-card/80 backdrop-blur border border-border p-5 sm:p-6 shadow-lg">
                {{-- Decorative background gradient --}}
                <div class="absolute -top-10 -right-10 w-32 h-32 bg-primary/10 rounded-full blur-2xl"></div>
                <div class="absolute -bottom-10 -left-10 w-24 h-24 bg-accent/10 rounded-full blur-2xl"></div>

                <div class="relative flex items-center gap-4">
                    {{-- Avatar --}}
                    <div class="relative shrink-0">
                        <div
                            class="w-14 h-14 sm:w-16 sm:h-16 rounded-full bg-primary/20 flex items-center justify-center text-2xl font-bold text-primary ring-4 ring-primary/10">
                            {{ strtoupper(substr(Auth::user()->username, 0, 1)) }}
                        </div>
                        <span class="absolute bottom-0 right-0 w-3.5 h-3.5 rounded-full ring-2 ring-card
                            {{ Auth::user()->status === 'active' ? 'bg-green-400' : 'bg-red-400' }}"></span>
                    </div>

                    <div class="flex-1 min-w-0">
                        <h2 class="text-xl font-bold text-foreground truncate">{{ Auth::user()->username }}</h2>
                        <p class="text-sm text-muted-foreground">Welcome back 👋</p>
                    </div>

                    <div class="shrink-0">
                        <span
                            class="px-3 py-1 text-xs font-semibold rounded-full
                            {{ Auth::user()->status === 'active' ? 'bg-green-400/10 text-green-400' : 'bg-red-400/10 text-red-400' }}">
                            {{ ucfirst(Auth::user()->status) }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- ===================== QUICK ACTIONS ===================== --}}
            <div class="grid grid-cols-2 gap-3">
                <a href="{{ route('deposit') }}"
                    class="group relative flex items-center gap-3 p-4 rounded-2xl bg-card/80 backdrop-blur border border-border hover:border-primary/50 shadow-sm hover:shadow-md transition-all duration-300 hover:-translate-y-0.5 overflow-hidden">
                    <div
                        class="absolute inset-0 bg-primary/5 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                    </div>
                    <span
                        class="relative flex items-center justify-center w-10 h-10 rounded-xl bg-primary/10 text-primary group-hover:scale-110 transition-transform">
                        <i data-lucide="arrow-down-to-line" class="w-5 h-5"></i>
                    </span>
                    <span class="relative font-semibold text-foreground">Recharge</span>
                </a>

                <a href="{{ route('withdrawal') }}"
                    class="group relative flex items-center gap-3 p-4 rounded-2xl bg-card/80 backdrop-blur border border-border hover:border-primary/50 shadow-sm hover:shadow-md transition-all duration-300 hover:-translate-y-0.5 overflow-hidden">
                    <div
                        class="absolute inset-0 bg-primary/5 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                    </div>
                    <span
                        class="relative flex items-center justify-center w-10 h-10 rounded-xl bg-primary/10 text-primary group-hover:scale-110 transition-transform">
                        <i data-lucide="arrow-up-from-line" class="w-5 h-5"></i>
                    </span>
                    <span class="relative font-semibold text-foreground">Withdraw</span>
                </a>
            </div>

            {{-- ===================== BALANCE CARD ===================== --}}
            <div
                class="relative overflow-hidden rounded-2xl bg-card/80 backdrop-blur border border-border p-5 shadow-lg">
                <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-primary via-accent to-secondary">
                </div>
                <div class="flex items-center justify-between mb-4">
                    <span class="text-sm font-medium text-muted-foreground">Account Balance</span>
                    <i data-lucide="wallet" class="w-5 h-5 text-primary"></i>
                </div>
                <p class="text-3xl font-extrabold text-foreground">
                    <x-currency-display :amount="(float) Auth::user()->wallet->balance" />
                </p>
            </div>

            {{-- ===================== MENU ITEMS ===================== --}}
            <div class="space-y-2">
                {{-- Gift Redemption (triggers modal) --}}
                <button x-data @click="$dispatch('open-modal', 'gift-redemption')"
                    class="group w-full flex items-center justify-between p-4 rounded-2xl bg-card/80 backdrop-blur border border-border hover:border-primary/30 shadow-sm hover:shadow transition-all duration-300">
                    <div class="flex items-center gap-3">
                        <span class="flex items-center justify-center w-10 h-10 rounded-xl bg-primary/10 text-primary">
                            <i data-lucide="gift" class="w-5 h-5"></i>
                        </span>
                        <span class="font-medium text-foreground">Gift Redemption</span>
                    </div>
                    <i data-lucide="chevron-right"
                        class="w-5 h-5 text-muted-foreground group-hover:text-primary transition-colors"></i>
                </button>

                {{-- Transactions --}}
                <a href="{{ route('usertransaction') }}"
                    class="group w-full flex items-center justify-between p-4 rounded-2xl bg-card/80 backdrop-blur border border-border hover:border-primary/30 shadow-sm hover:shadow transition-all duration-300">
                    <div class="flex items-center gap-3">
                        <span class="flex items-center justify-center w-10 h-10 rounded-xl bg-primary/10 text-primary">
                            <i data-lucide="arrow-left-right" class="w-5 h-5"></i>
                        </span>
                        <span class="font-medium text-foreground">Transactions</span>
                    </div>
                    <i data-lucide="chevron-right"
                        class="w-5 h-5 text-muted-foreground group-hover:text-primary transition-colors"></i>
                </a>

                {{-- Invite Friends --}}
                <a href="{{ route('team') }}"
                    class="group w-full flex items-center justify-between p-4 rounded-2xl bg-card/80 backdrop-blur border border-border hover:border-primary/30 shadow-sm hover:shadow transition-all duration-300">
                    <div class="flex items-center gap-3">
                        <span class="flex items-center justify-center w-10 h-10 rounded-xl bg-primary/10 text-primary">
                            <i data-lucide="users" class="w-5 h-5"></i>
                        </span>
                        <span class="font-medium text-foreground">Invite Friends</span>
                    </div>
                    <i data-lucide="chevron-right"
                        class="w-5 h-5 text-muted-foreground group-hover:text-primary transition-colors"></i>
                </a>

                {{-- About Us --}}
                <a href="{{ route('about') }}"
                    class="group w-full flex items-center justify-between p-4 rounded-2xl bg-card/80 backdrop-blur border border-border hover:border-primary/30 shadow-sm hover:shadow transition-all duration-300">
                    <div class="flex items-center gap-3">
                        <span class="flex items-center justify-center w-10 h-10 rounded-xl bg-primary/10 text-primary">
                            <i data-lucide="info" class="w-5 h-5"></i>
                        </span>
                        <span class="font-medium text-foreground">About Us</span>
                    </div>
                    <i data-lucide="chevron-right"
                        class="w-5 h-5 text-muted-foreground group-hover:text-primary transition-colors"></i>
                </a>
            </div>

            {{-- ===================== LOGOUT BUTTON ===================== --}}
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="w-full flex items-center justify-center gap-2 rounded-2xl border border-destructive/30 bg-destructive/10 py-4 px-4 text-sm font-medium text-destructive hover:bg-destructive/20 hover:border-destructive/50 transition-all duration-300 active:scale-[0.98]">
                    <i data-lucide="log-out" class="w-4 h-4"></i>
                    <span>Log Out</span>
                </button>
            </form>

        </div>
    </div>

    {{-- ===================== GIFT REDEMPTION MODAL ===================== --}}
    <div x-data="{ show: false }" x-on:open-modal.window="if($event.detail === 'gift-redemption') show = true"
        x-show="show" x-transition.opacity
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4"
        style="display: none;">
        <div @click.away="show = false" x-show="show" x-transition.scale.origin-center
            class="relative w-full max-w-md rounded-2xl shadow-2xl border border-primary/30 bg-card/90 backdrop-blur-xl p-6 sm:p-8 text-foreground">
            {{-- Close Button --}}
            <button @click="show = false"
                class="absolute top-3 right-3 rounded-full p-2 bg-muted/50 hover:bg-muted text-muted-foreground transition min-h-[44px] min-w-[44px] flex items-center justify-center">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>

            <h2 class="text-xl font-bold text-primary mb-4">🎁 Redeem Gift Code</h2>

            <form action="{{ route('gift.redeem') }}" method="POST" class="space-y-4">
                @csrf
                <p class="text-sm text-muted-foreground">Enter your gift code below to receive rewards.</p>
                <input type="text" name="gift_code" placeholder="GIFT-XXXX-XXXX" required
                    class="w-full bg-background border border-border rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-primary">

                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="show = false"
                        class="px-5 py-2.5 rounded-xl border border-border text-muted-foreground hover:bg-muted transition">Cancel</button>
                    <button type="submit"
                        class="px-5 py-2.5 rounded-xl bg-primary text-primary-foreground hover:bg-primary/90 transition shadow-lg shadow-primary/25">Redeem</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>