<x-app-layout>
    <section class="min-h-screen bg-linear-to-bl from-card to-secondary/50 px-4 py-6 sm:px-8">
        <div class="p-8" x-data="{ paymentMethod: 'mpesa' }">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-bold text-foreground">Top up your wallet</h2>
            </div>

            @auth
                @if (strtoupper(Auth::user()->country) === 'KE' || strtolower(Auth::user()->country) === 'kenya')
                    <!-- Mobile Money Selection -->
                    <div class="mb-6">
                        <h3 class="text-lg font-medium text-foreground mb-3">Select Mobile Money</h3>
                        <div class="grid gap-3 grid-cols-2">
                            <!-- M-Pesa Option -->
                            <div class="relative">
                                <input class="peer hidden" id="mpesa" type="radio" name="payment_method" value="mpesa"
                                    x-model="paymentMethod" checked />
                                <label
                                    class="peer-checked:border-primary peer-checked:bg-primary/5 flex cursor-pointer flex-col items-center justify-center rounded-lg border border-border p-4"
                                    for="mpesa">
                                    <img src="https://upload.wikimedia.org/wikipedia/commons/1/15/M-PESA_LOGO-01.svg"
                                        alt="M-Pesa" class="h-10 mb-2">
                                    <span class="text-sm text-muted-foreground">STK PUSH</span>
                                </label>
                            </div>

                            <!-- Manual Deposit Option -->
                            <div class="relative">
                                <input class="peer hidden" id="manual" type="radio" name="payment_method"
                                    value="manual" x-model="paymentMethod" />
                                <label
                                    class="peer-checked:border-primary peer-checked:bg-primary/5 flex cursor-pointer flex-col items-center justify-center rounded-lg border border-border p-4"
                                    for="manual">
                                    <img src="https://upload.wikimedia.org/wikipedia/commons/1/15/M-PESA_LOGO-01.svg"
                                        alt="Manual Deposit" class="h-10 mb-2">
                                    <span class="text-sm text-muted-foreground">Manual</span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- M-Pesa Form -->
                    <form method="POST" action="{{ route('deposit.store') }}" x-show="paymentMethod === 'mpesa'">
                        @csrf
                        <div class="mb-6">
                            <label for="phone" class="block text-sm font-medium text-foreground mb-1">Mobile
                                Number</label>
                            <div class="mt-1 relative rounded-md shadow-sm">
                                <div class="absolute inset-y-0 left-0 flex items-center">
                                    <span class="text-muted-foreground px-3 sm:text-sm">+254</span>
                                </div>
                                <input type="tel" name="phone" id="phone"
                                    class="focus:ring-primary focus:border-primary block w-full pl-16 py-2 border-border rounded-md"
                                    placeholder="" pattern="^(7|1)\d{8}$"
                                    title="Enter a valid Kenyan mobile number (7XXXXXXXX or 1XXXXXXXX)">
                            </div>
                        </div>

                        <div class="mb-8">
                            <div class="flex justify-between items-center mb-2">
                                <label for="amount" class="block text-sm font-medium text-foreground">Amount</label>
                                <span class="text-xs text-muted-foreground">Minimum: KES 10</span>
                            </div>
                            <div class="relative rounded-md shadow-sm">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <span class="text-muted-foreground sm:text-sm">KES</span>
                                </div>
                                <input type="number" name="amount" id="amount"
                                    class="focus:ring-primary focus:border-primary block w-full pl-12 pr-12 py-3 border-border rounded-md"
                                    placeholder="0" min="1" step="1">
                            </div>
                        </div>

                        <button type="submit"
                            class="w-full flex justify-center py-3 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-primary-foreground bg-primary hover:bg-primary/90 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-ring transition duration-150 ease-in-out">
                            Deposit via M-Pesa
                        </button>
                    </form>

                    <!-- Manual Deposit Info -->
                    <div x-show="paymentMethod === 'manual'">
                        <div class="bg-muted border border-border rounded-lg p-4 mb-6">
                            <h4 class="text-sm font-medium text-foreground mb-2">Manual Money Deposit</h4>
                            <div class="space-y-3">
                                <div
                                    class="flex items-center justify-between bg-card px-3 py-2 rounded border border-border">
                                    <span id="manual-name" class="font-mono">Peter</span>
                                </div>
                                <div
                                    class="flex items-center justify-between bg-card px-3 py-2 rounded border border-border">
                                    <span id="manual-account" class="font-mono">0725709877</span>
                                    <button onclick="copyToClipboard('manual-account')"
                                        class="text-primary hover:text-primary/80 text-sm font-medium">
                                        Copy
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @elseif (strtoupper(Auth::user()->country) === 'UG')
                    <x-deposit.mobile-money title="MTN Mobile Money (Uganda) → M-PESA (Kenya)" color="dark"
                        :steps="[
                            ['Dial', '*165#'],
                            ['Select', '6. Send Money'],
                            ['Choose', '1. East Africa'],
                            ['Select', 'Kenya'],
                            ['Enter recipient', config('app.mpesa_number'), true],
                            ['Enter amount (UGX)'],
                            ['Confirm recipient', config('app.mpesa_name')],
                        ]" :recipient="config('app.mpesa_name')" currency="UGX" :number="config('app.mpesa_number')" />
                @elseif (strtoupper(Auth::user()->country) === 'SS')
                    <x-deposit.mobile-money title="MTN Mobile Money (South Sudan)" color="success" :steps="[
                        ['Dial', '*200#'],
                        ['Select', 'International Transfer'],
                        ['Choose', 'Kenya / M-PESA'],
                        ['Enter recipient', config('app.mpesa_number'), true],
                        ['Enter amount (RWF)'],
                        ['Confirm recipient', config('app.mpesa_name')],
                    ]"
                        :recipient="config('app.mpesa_name')" currency="RWF" :number="config('app.mpesa_number')" />
                @elseif (strtoupper(Auth::user()->country) === 'ZA' || strtolower(Auth::user()->country) === 'south-africa')
                    <div class="rounded-lg border bg-card text-foreground justify-center">
                        <div class="block">
                            <h4 class="block mb-3 text-base font-bold text-primary sm:mb-4 sm:text-lg">USDT TRC20 Payment
                            </h4>
                            <span class="block mb-3 text-xs">Send payment to the wallet below and upload proof</span>
                        </div>
                        <x-text-input id="btcInput" type="text" value="TE5QAGu3QnfinzpkaFVn7GYHJsLun58Dbw" readonly />
                        <button onclick="copyToClipboardBTC('btcInput')"
                            class="ml-1 inline-flex items-center rounded border border-border bg-background px-1.5 py-0.5 text-xs text-foreground hover:bg-accent">
                            Copy
                        </button>
                    </div>
                @endif
            @endauth
        </div>

        <script>
            function copyToClipboard(elementId) {
                const element = document.getElementById(elementId);
                if (!element) return;

                const text = element.textContent.trim();
                const tempInput = document.createElement('input');
                tempInput.value = text;
                document.body.appendChild(tempInput);
                tempInput.select();

                try {
                    if (document.execCommand('copy')) {
                        notify({
                            type: 'success',
                            title: 'Copied!',
                            message: 'Account number copied to clipboard!',
                            duration: 3000
                        });
                        const originalText = element.textContent;
                        element.textContent = 'Copied!';
                        element.classList.add('text-success');
                        setTimeout(() => {
                            element.textContent = originalText;
                            element.classList.remove('text-success');
                        }, 2000);
                    }
                } catch (err) {
                    notify({
                        type: 'error',
                        title: 'Error',
                        message: 'Failed to copy text',
                        duration: 3000
                    });
                } finally {
                    document.body.removeChild(tempInput);
                }
            }

            function copyToClipboardBTC(elementId) {
                const element = document.getElementById(elementId);
                if (!element) return;

                const text = element.textContent.trim();
                const tempInput = document.createElement('input');
                tempInput.value = text;
                document.body.appendChild(tempInput);
                tempInput.select();

                try {
                    if (document.execCommand('copy')) {
                        notify({
                            type: 'success',
                            title: 'Copied!',
                            message: 'TRC Address copied to clipboard!',
                            duration: 3000
                        });
                        const originalText = element.textContent;
                        element.textContent = 'Copied!';
                        element.classList.add('text-success');
                        setTimeout(() => {
                            element.textContent = originalText;
                            element.classList.remove('text-success');
                        }, 2000);
                    }
                } catch (err) {
                    notify({
                        type: 'error',
                        title: 'Error',
                        message: 'Failed to copy text',
                        duration: 3000
                    });
                } finally {
                    document.body.removeChild(tempInput);
                }
            }
        </script>
    </section>
</x-app-layout>
