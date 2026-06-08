<x-app-layout>
    <div class="min-h-screen bg-linear-to-br from-background via-background to-primary/5 px-4 py-6 sm:px-6 lg:px-8">
        <div class="max-w-lg mx-auto space-y-6">

            {{-- Page Header --}}
            <div class="text-center sm:text-left">
                <h1 class="text-3xl font-extrabold tracking-tight text-primary">Top Up Wallet</h1>
                <p class="text-muted-foreground mt-1">Add funds quickly and securely.</p>
            </div>

            @auth
                {{-- ===================== COUNTRY: KENYA ===================== --}}
                @if (strtoupper(Auth::user()->country) === 'KE' || strtolower(Auth::user()->country) === 'kenya')
                    <div x-data="{ paymentMethod: 'mpesa' }" class="space-y-6">
                        {{-- Payment Method Selector --}}
                        <div class="grid grid-cols-2 gap-3">
                            <button @click="paymentMethod = 'mpesa'" :class="paymentMethod === 'mpesa' 
                                                    ? 'border-primary bg-primary/5 ring-1 ring-primary/30' 
                                                    : 'border-border bg-card/80'"
                                class="flex flex-col items-center justify-center p-4 rounded-2xl border backdrop-blur transition-all duration-300 hover:-translate-y-0.5">
                                <img src="https://upload.wikimedia.org/wikipedia/commons/1/15/M-PESA_LOGO-01.svg" alt="M-Pesa"
                                    class="h-8 mb-2">
                                <span class="text-xs font-medium text-muted-foreground">STK Push</span>
                            </button>

                            <button @click="paymentMethod = 'manual'" :class="paymentMethod === 'manual' 
                                                    ? 'border-primary bg-primary/5 ring-1 ring-primary/30' 
                                                    : 'border-border bg-card/80'"
                                class="flex flex-col items-center justify-center p-4 rounded-2xl border backdrop-blur transition-all duration-300 hover:-translate-y-0.5">
                                <i data-lucide="landmark" class="w-8 h-8 text-primary mb-2"></i>
                                <span class="text-xs font-medium text-muted-foreground">Manual Deposit</span>
                            </button>
                        </div>

                        {{-- M-Pesa STK Push Form --}}
                        <div x-show="paymentMethod === 'mpesa'" x-transition.opacity.duration.200ms>
                            <form method="POST" action="{{ route('deposit.store') }}" class="space-y-5">
                                @csrf
                                <div class="bg-card/80 backdrop-blur border border-border rounded-2xl p-5 shadow-sm">
                                    <label for="phone" class="block text-sm font-medium text-foreground mb-2">
                                        M-Pesa Number
                                    </label>
                                    <div class="relative">
                                        <span
                                            class="absolute left-3 top-1/2 -translate-y-1/2 text-muted-foreground text-sm font-medium">+254</span>
                                        <input type="tel" name="phone" id="phone" placeholder="712345678" pattern="^(7|1)\d{8}$"
                                            required
                                            class="w-full pl-16 pr-4 py-3 bg-background border border-border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary transition">
                                    </div>
                                    <p class="text-xs text-muted-foreground mt-2">Enter your M-Pesa registered number (7XXXXXXXX
                                        or 1XXXXXXXX).</p>
                                </div>

                                <div class="bg-card/80 backdrop-blur border border-border rounded-2xl p-5 shadow-sm">
                                    <div class="flex justify-between items-center mb-2">
                                        <label for="amount" class="text-sm font-medium text-foreground">Amount</label>
                                        <span class="text-xs text-muted-foreground">Min KES 10</span>
                                    </div>
                                    <div class="relative">
                                        <span
                                            class="absolute left-3 top-1/2 -translate-y-1/2 text-muted-foreground text-sm font-medium">KES</span>
                                        <input type="number" name="amount" id="amount" placeholder="0" min="10" step="1"
                                            required
                                            class="w-full pl-16 pr-4 py-3 bg-background border border-border rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-primary transition">
                                    </div>
                                </div>

                                <button type="submit"
                                    class="w-full py-3.5 rounded-xl font-semibold bg-primary text-primary-foreground hover:bg-primary/90 shadow-lg shadow-primary/25 transition-all duration-300 active:scale-[0.98]">
                                    Deposit via M-Pesa
                                </button>
                            </form>
                        </div>

                        {{-- Manual Deposit Info --}}
                        <div x-show="paymentMethod === 'manual'" x-transition.opacity.duration.200ms>
                            <div class="bg-card/80 backdrop-blur border border-border rounded-2xl p-5 shadow-sm space-y-4">
                                <h4 class="font-semibold text-foreground flex items-center gap-2">
                                    <i data-lucide="landmark" class="w-5 h-5 text-primary"></i>
                                    Manual Deposit Instructions
                                </h4>
                                <p class="text-sm text-muted-foreground">
                                    Send money via M-Pesa to the account below and your wallet will be credited automatically
                                    within minutes.
                                </p>
                                <div class="grid gap-3">
                                    <div class="flex items-center justify-between bg-muted/30 rounded-xl px-4 py-3">
                                        <span class="text-sm font-medium text-foreground">Account Name</span>
                                        <span class="font-mono text-sm text-primary">Peter</span>
                                    </div>
                                    <div class="flex items-center justify-between bg-muted/30 rounded-xl px-4 py-3">
                                        <span class="text-sm font-medium text-foreground">Phone Number</span>
                                        <div class="flex items-center gap-2">
                                            <span class="font-mono text-sm text-primary">0725709877</span>
                                            <button @click="copy('0725709877')"
                                                class="text-xs text-primary hover:underline">Copy</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- ===================== COUNTRY: UGANDA ===================== --}}
                @elseif (strtoupper(Auth::user()->country) === 'UG')
                    <div class="bg-card/80 backdrop-blur border border-border rounded-2xl p-5 shadow-sm space-y-4">
                        <h4 class="font-semibold text-foreground flex items-center gap-2">
                            <img src="https://upload.wikimedia.org/wikipedia/commons/1/15/M-PESA_LOGO-01.svg" alt="M-Pesa"
                                class="h-6">
                            MTN Mobile Money → M-PESA (Kenya)
                        </h4>
                        <ol class="space-y-2 text-sm text-muted-foreground list-decimal list-inside">
                            <li>Dial <span class="font-mono text-primary">*165#</span></li>
                            <li>Select <span class="font-mono text-primary">6. Send Money</span></li>
                            <li>Choose <span class="font-mono text-primary">1. East Africa</span></li>
                            <li>Select <span class="font-mono text-primary">Kenya</span></li>
                            <li>Enter recipient: <span class="font-mono text-primary">{{ config('app.mpesa_number') }}</span>
                            </li>
                            <li>Enter amount (UGX)</li>
                            <li>Confirm recipient: <span class="font-mono text-primary">{{ config('app.mpesa_name') }}</span>
                            </li>
                        </ol>
                    </div>

                    {{-- ===================== COUNTRY: SOUTH SUDAN ===================== --}}
                @elseif (strtoupper(Auth::user()->country) === 'SS')
                    <div class="bg-card/80 backdrop-blur border border-border rounded-2xl p-5 shadow-sm space-y-4">
                        <h4 class="font-semibold text-foreground flex items-center gap-2">
                            <i data-lucide="smartphone" class="w-5 h-5 text-primary"></i>
                            MTN Mobile Money (South Sudan) → M-PESA (Kenya)
                        </h4>
                        <ol class="space-y-2 text-sm text-muted-foreground list-decimal list-inside">
                            <li>Dial <span class="font-mono text-primary">*200#</span></li>
                            <li>Select <span class="font-mono text-primary">International Transfer</span></li>
                            <li>Choose <span class="font-mono text-primary">Kenya / M-PESA</span></li>
                            <li>Enter recipient: <span class="font-mono text-primary">{{ config('app.mpesa_number') }}</span>
                            </li>
                            <li>Enter amount (RWF)</li>
                            <li>Confirm recipient: <span class="font-mono text-primary">{{ config('app.mpesa_name') }}</span>
                            </li>
                        </ol>
                    </div>

                    {{-- ===================== COUNTRY: SOUTH AFRICA ===================== --}}
                @elseif (strtoupper(Auth::user()->country) === 'ZA' || strtolower(Auth::user()->country) === 'south-africa')
                    <div class="bg-card/80 backdrop-blur border border-border rounded-2xl p-5 shadow-sm space-y-4">
                        <h4 class="font-semibold text-foreground flex items-center gap-2">
                            <i data-lucide="bitcoin" class="w-5 h-5 text-primary"></i>
                            USDT TRC20 Payment
                        </h4>
                        <p class="text-sm text-muted-foreground">Send USDT (TRC20) to the address below and upload proof of
                            payment.</p>
                        <div class="relative">
                            <input id="usdtAddress" type="text" value="TE5QAGu3QnfinzpkaFVn7GYHJsLun58Dbw" readonly
                                class="w-full bg-background border border-border rounded-xl px-4 py-3 text-sm font-mono pr-20">
                            <button @click="copy('TE5QAGu3QnfinzpkaFVn7GYHJsLun58Dbw')"
                                class="absolute right-2 top-1/2 -translate-y-1/2 text-xs text-primary hover:underline px-3 py-1.5 rounded-lg bg-primary/10">
                                Copy
                            </button>
                        </div>
                    </div>
                @endif
            @endauth
        </div>
    </div>
</x-app-layout>

{{-- Global copy function --}}
<script>
    window.copy = (text) => {
        if (navigator.clipboard) {
            navigator.clipboard.writeText(text).then(() => {
                window.notify({ type: 'success', title: 'Copied!', message: 'Copied to clipboard.', duration: 3000 });
            }).catch(() => {
                window.notify({ type: 'error', title: 'Failed', message: 'Could not copy text.', duration: 3000 });
            });
        } else {
            // Fallback
            const el = document.createElement('textarea');
            el.value = text;
            document.body.appendChild(el);
            el.select();
            try {
                document.execCommand('copy');
                window.notify({ type: 'success', title: 'Copied!', message: 'Copied to clipboard.', duration: 3000 });
            } catch (err) {
                window.notify({ type: 'error', title: 'Failed', message: 'Could not copy text.', duration: 3000 });
            }
            document.body.removeChild(el);
        }
    };
</script>