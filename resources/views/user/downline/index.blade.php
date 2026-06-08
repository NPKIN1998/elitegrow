{{-- resources/views/user/downline/index.blade.php --}}
<x-app-layout>
    <div class="min-h-screen bg-linear-to-br from-background via-background to-primary/5 px-4 py-6 sm:px-6 lg:px-8">
        <div class="max-w-5xl mx-auto space-y-6">

            {{-- Referral Link Card --}}
            <div class="mb-6" x-data="{
                referralLink: '{{ Auth::user()->referralLink }}',
                copied: false,
                copyToClipboard() {
                    navigator.clipboard.writeText(this.referralLink)
                        .then(() => {
                            this.copied = true;
                            setTimeout(() => this.copied = false, 2000);
                            window.notify({
                                type: 'success',
                                title: 'Copied!',
                                message: 'Referral link copied to clipboard.'
                            });
                        })
                        .catch(() => {
                            window.notify({
                                type: 'error',
                                title: 'Failed',
                                message: 'Could not copy link. Please try again.'
                            });
                        });
                }
            }">
                <div class="bg-card/80 backdrop-blur border border-border rounded-2xl p-5 shadow-sm">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="font-semibold text-foreground tracking-tight">Your Referral Link</h3>
                        <span class="text-xs text-muted-foreground">Share & Earn</span>
                    </div>

                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                        <div class="flex-1 relative">
                            <input type="text" x-model="referralLink" readonly @click="copyToClipboard"
                                class="w-full bg-background border border-border rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-primary pr-10 cursor-pointer">
                            <div class="absolute right-0 top-0 bottom-0 flex items-center pr-3 pointer-events-none">
                                <i data-lucide="link" class="w-4 h-4 text-muted-foreground"></i>
                            </div>
                        </div>
                        <button @click="copyToClipboard"
                            class="bg-primary text-primary-foreground px-4 py-3 rounded-xl hover:bg-primary/90 transition-all duration-200 flex items-center justify-center gap-2 min-h-11">
                            <i data-lucide="copy" class="w-4 h-4"></i>
                            <span class="text-sm font-medium hidden sm:inline"
                                x-text="copied ? 'Copied!' : 'Copy'"></span>
                        </button>
                    </div>

                    <div x-show="copied" x-transition.duration.300ms
                        class="mt-3 p-2 bg-secondary/10 border border-secondary/20 rounded-lg flex items-center gap-2">
                        <i data-lucide="check-circle" class="w-4 h-4 text-secondary shrink-0"></i>
                        <p class="text-xs text-secondary font-medium">Link copied to clipboard!</p>
                    </div>
                    <p class="text-xs text-muted-foreground mt-3" x-show="!copied">
                        Share this link with friends and earn commissions when they join!
                    </p>
                </div>
            </div>

            {{-- Page Header --}}
            <div class="text-center sm:text-left">
                <h1 class="text-3xl font-extrabold tracking-tight text-primary">My Team</h1>
                <p class="text-muted-foreground mt-1">Your referral network at a glance.</p>
            </div>

            {{-- Tabs --}}
            <div x-data="{ activeTab: 'level1' }" class="space-y-6">
                <!-- Tab Buttons -->
                <div class="flex gap-1 rounded-xl bg-muted/40 p-1 w-fit">
                    <button @click="activeTab = 'level1'" :class="activeTab === 'level1' 
                                ? 'bg-card text-primary shadow-sm' 
                                : 'text-muted-foreground hover:text-foreground'"
                        class="px-5 py-2 text-sm font-medium rounded-lg transition-all duration-200">
                        Level 1 (Direct)
                    </button>
                    <button @click="activeTab = 'level2'" :class="activeTab === 'level2' 
                                ? 'bg-card text-primary shadow-sm' 
                                : 'text-muted-foreground hover:text-foreground'"
                        class="px-5 py-2 text-sm font-medium rounded-lg transition-all duration-200">
                        Level 2 (Indirect)
                    </button>
                </div>

                {{-- Level 1 Panel --}}
                <div x-show="activeTab === 'level1'" x-transition.opacity.duration.200ms>
                    @if ($level1Downline->count())
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach ($level1Downline as $downline)
                                <div
                                    class="group relative bg-card/80 backdrop-blur border border-border rounded-2xl p-4 sm:p-5 shadow-sm hover:shadow-lg transition-all duration-300 hover:-translate-y-0.5 overflow-hidden">
                                    <div class="absolute top-0 left-0 w-1.5 h-full rounded-l-2xl
                                                {{ $downline->status === 'active' ? 'bg-green-400' : 'bg-red-400' }}"></div>
                                    <div class="flex items-start gap-3 sm:gap-4">
                                        <div class="relative shrink-0">
                                            <div
                                                class="w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-primary/10 text-primary flex items-center justify-center font-bold text-lg">
                                                {{ strtoupper(substr($downline->username, 0, 1)) }}
                                            </div>
                                            <span
                                                class="absolute -bottom-0.5 -right-0.5 w-3 h-3 rounded-full ring-2 ring-card
                                                        {{ $downline->status === 'active' ? 'bg-green-400' : 'bg-red-400' }}"></span>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <h3 class="text-base font-semibold text-foreground truncate">
                                                {{ $downline->username }}</h3>
                                            <div class="mt-1.5 space-y-1 text-xs sm:text-sm text-muted-foreground">
                                                <p class="flex items-center gap-1.5 truncate">
                                                    <i data-lucide="phone" class="w-3.5 h-3.5 shrink-0"></i>
                                                    <span>{{ $downline->phone ?: '—' }}</span>
                                                </p>
                                                <p class="flex items-center gap-1.5">
                                                    <i data-lucide="calendar" class="w-3.5 h-3.5 shrink-0"></i>
                                                    <span>{{ $downline->created_at->format('M d, Y') }}</span>
                                                </p>
                                                <p class="flex items-center gap-1.5 font-medium">
                                                    @if ($downline->status === 'active')
                                                        <i data-lucide="check-circle"
                                                            class="w-3.5 h-3.5 text-green-400 shrink-0"></i>
                                                        <span class="text-green-400">Active</span>
                                                    @else
                                                        <i data-lucide="x-circle" class="w-3.5 h-3.5 text-red-400 shrink-0"></i>
                                                        <span class="text-red-400">Inactive</span>
                                                    @endif
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="mt-6">
                            {{ $level1Downline->appends(['level2_page' => request('level2_page')])->links() }}
                        </div>
                    @else
                        <div class="flex flex-col items-center justify-center py-16 px-4 text-center">
                            <div class="w-16 h-16 rounded-full bg-muted/40 flex items-center justify-center mb-4">
                                <i data-lucide="users" class="w-8 h-8 text-muted-foreground"></i>
                            </div>
                            <p class="text-muted-foreground text-sm max-w-xs">No Level 1 referrals yet. Share your referral
                                link to start building your team!</p>
                        </div>
                    @endif
                </div>

                {{-- Level 2 Panel --}}
                <div x-show="activeTab === 'level2'" x-transition.opacity.duration.200ms>
                    @if ($level2Downline->count())
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach ($level2Downline as $downline)
                                <div
                                    class="group relative bg-card/80 backdrop-blur border border-border rounded-2xl p-4 sm:p-5 shadow-sm hover:shadow-lg transition-all duration-300 hover:-translate-y-0.5 overflow-hidden">
                                    <div class="absolute top-0 left-0 w-1.5 h-full rounded-l-2xl
                                                {{ $downline->status === 'active' ? 'bg-green-400' : 'bg-red-400' }}"></div>
                                    <div class="flex items-start gap-3 sm:gap-4">
                                        <div class="relative shrink-0">
                                            <div
                                                class="w-10 h-10 sm:w-12 sm:h-12 rounded-full bg-primary/10 text-primary flex items-center justify-center font-bold text-lg">
                                                {{ strtoupper(substr($downline->username, 0, 1)) }}
                                            </div>
                                            <span
                                                class="absolute -bottom-0.5 -right-0.5 w-3 h-3 rounded-full ring-2 ring-card
                                                        {{ $downline->status === 'active' ? 'bg-green-400' : 'bg-red-400' }}"></span>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <h3 class="text-base font-semibold text-foreground truncate">
                                                {{ $downline->username }}</h3>
                                            <div class="mt-1.5 space-y-1 text-xs sm:text-sm text-muted-foreground">
                                                <p class="flex items-center gap-1.5 truncate">
                                                    <i data-lucide="phone" class="w-3.5 h-3.5 shrink-0"></i>
                                                    <span>{{ $downline->phone ?: '—' }}</span>
                                                </p>
                                                <p class="flex items-center gap-1.5">
                                                    <i data-lucide="calendar" class="w-3.5 h-3.5 shrink-0"></i>
                                                    <span>{{ $downline->created_at->format('M d, Y') }}</span>
                                                </p>
                                                <p class="flex items-center gap-1.5 font-medium">
                                                    @if ($downline->status === 'active')
                                                        <i data-lucide="check-circle"
                                                            class="w-3.5 h-3.5 text-green-400 shrink-0"></i>
                                                        <span class="text-green-400">Active</span>
                                                    @else
                                                        <i data-lucide="x-circle" class="w-3.5 h-3.5 text-red-400 shrink-0"></i>
                                                        <span class="text-red-400">Inactive</span>
                                                    @endif
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="mt-6">
                            {{ $level2Downline->appends(['level1_page' => request('level1_page')])->links() }}
                        </div>
                    @else
                        <div class="flex flex-col items-center justify-center py-16 px-4 text-center">
                            <div class="w-16 h-16 rounded-full bg-muted/40 flex items-center justify-center mb-4">
                                <i data-lucide="users" class="w-8 h-8 text-muted-foreground"></i>
                            </div>
                            <p class="text-muted-foreground text-sm max-w-xs">No Level 2 referrals yet. These are people
                                referred by your direct referrals.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>