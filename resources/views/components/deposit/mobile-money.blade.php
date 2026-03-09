@props(['title', 'color' => 'dark', 'steps' => [], 'recipient', 'currency', 'number'])

@php
    // Define color schemes
    $colorSchemes = [
        'dark' => [
            'bg' => 'bg-card',
            'text' => 'text-foreground',
            'border' => 'border-border',
        ],
        'success' => [
            'bg' => 'bg-success',
            'text' => 'text-white',
            'border' => 'border-success-500',
        ],
    ];

    // Validate and format steps
    $validSteps = collect($steps)->filter(fn($step) => is_array($step) && count($step) >= 2)->values()->toArray();
@endphp

<div class="rounded-lg border {{ $colorSchemes[$color]['border'] }} {{ $colorSchemes[$color]['bg'] }} shadow-sm">
    <div class="p-4 sm:p-6">
        <h5 class="mb-3 text-base font-bold text-primary sm:mb-4 sm:text-lg">{{ $title }}</h5>

        <p class="mb-3 text-xs {{ $colorSchemes[$color]['text'] }} sm:mb-4 sm:text-sm">
            To complete your deposit, follow these steps:
        </p>

        <ol class="mb-4 space-y-2 ps-3 text-xs {{ $colorSchemes[$color]['text'] }} sm:mb-6 sm:ps-4 sm:text-sm">
            @foreach ($validSteps as $index => $step)
                <li class="flex items-start gap-1.5 sm:gap-2">
                    <span
                        class="mt-0.5 flex h-4 w-4 items-center justify-center rounded-full bg-primary/10 text-[0.6rem] font-medium text-primary sm:h-5 sm:w-5 sm:text-xs">
                        {{ $index + 1 }}
                    </span>
                    <span>
                        {{ $step[0] }}:
                        <strong
                            @if (isset($step[2]) && $step[2] === true) id="momo-number-{{ $index }}" class="font-medium text-success" @else class="font-medium text-primary" @endif>
                            {{ $step[1] ?? '' }}
                        </strong>
                        @if (isset($step[2]) && $step[2] === true)
                            <button onclick="copyToClipboard('momo-number-{{ $index }}')"
                                class="ml-1 inline-flex items-center rounded border border-border bg-background px-1.5 py-0.5 text-xs text-foreground hover:bg-accent">
                                Copy
                            </button>
                        @endif
                    </span>
                </li>
            @endforeach
        </ol>

        <p class="mt-2 text-xs {{ $colorSchemes[$color]['text'] }} sm:text-sm">
            <strong>Recipient Name:</strong> <span class="font-medium text-accent">{{ $recipient }}</span>
        </p>

        <hr class="my-4 {{ $colorSchemes[$color]['border'] }} sm:my-6">

        <form id="depositForm" action="{{ route('user.deposit.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="email" value="{{ Auth::user()->email }}">
            <input type="hidden" name="phone" value="{{ Auth::user()->phone }}">
            <input type="hidden" name="username" value="{{ Auth::user()->username }}">
            <input type="hidden" name="country" value="{{ Auth::user()->country }}">

            <div class="mb-3 sm:mb-4">
                <label class="mb-1 block text-xs font-medium {{ $colorSchemes[$color]['text'] }} sm:mb-2 sm:text-sm">
                    Upload Proof of Payment:
                </label>
                <input type="file" name="images" accept="image/*,.pdf" required
                    class="block w-full rounded-md border border-border bg-background px-2 py-1.5 text-xs text-foreground file:mr-2 file:rounded-md file:border-0 file:bg-primary file:px-3 file:py-1.5 file:text-xs file:font-medium file:text-primary-foreground hover:file:bg-primary/90 focus:border-primary focus:ring-primary sm:px-3 sm:py-2 sm:text-sm sm:file:px-4 sm:file:py-2 sm:file:text-sm">
            </div>

            <div class="mb-4 sm:mb-6">
                <label
                    class="mb-1 block text-xs font-medium {{ is_array($colorSchemes[$color]['text'] ?? null) ? '' : $colorSchemes[$color]['text'] ?? '' }} sm:mb-2 sm:text-sm">
                    Amount ({{ is_array($currency) ? '' : $currency }}):
                </label>
                <input type="number" id="amount" name="amount" min="1" step="any" required
                    class="block w-full rounded-md border border-border bg-background px-2 py-1.5 text-xs text-foreground placeholder:text-muted-foreground focus:border-primary focus:ring-primary sm:px-3 sm:py-2 sm:text-sm"
                    placeholder="e.g. 5000">
            </div>

            <button type="submit"
                class="w-full rounded-md bg-primary px-3 py-1.5 text-xs font-medium text-primary-foreground shadow-sm hover:bg-primary/90 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-1 sm:px-4 sm:py-2 sm:text-sm sm:focus:ring-offset-2">
                Confirm Payment
            </button>
        </form>
    </div>
</div>

<script>
    // Initialize when DOM is fully loaded
    document.addEventListener('DOMContentLoaded', function() {
        // Enhanced form validation with debouncing
        function initializeDepositForm() {
            try {
                const depositForm = document.getElementById('depositForm');
                if (!depositForm) {
                    console.warn('Deposit form not found - check element ID');
                    return;
                }

                // Store references to form elements
                const amountInput = document.getElementById('amountInput');
                const fileInput = depositForm.querySelector('input[name="images"]');

                // Add input validation for better UX
                if (amountInput) {
                    amountInput.addEventListener('input', function() {
                        if (this.value && parseFloat(this.value) <= 0) {
                            this.setCustomValidity('Amount must be greater than 0');
                        } else {
                            this.setCustomValidity('');
                        }
                    });
                }

                depositForm.addEventListener('submit', function(e) {
                    e.preventDefault();

                    // Validate form
                    const isAmountValid = validateAmount(amountInput);
                    const isFileValid = validateFile(fileInput);

                    if (isAmountValid && isFileValid) {
                        processFormSubmission(depositForm);
                    }
                });

            } catch (error) {
                console.error('Form initialization failed:', error);
                showErrorNotification();
            }
        }

        // Modular validation functions
        function validateAmount(amountInput) {
            if (!amountInput?.value || parseFloat(amountInput.value) <= 0) {
                notify({
                    type: 'error',
                    title: 'Invalid Amount',
                    message: 'Please enter a valid amount greater than 0',
                    duration: 3000
                });
                return false;
            }
            return true;
        }

        function validateFile(fileInput) {
            if (!fileInput?.files?.length) {
                notify({
                    type: 'error',
                    title: 'File Required',
                    message: 'Please upload proof of payment',
                    duration: 3000
                });
                return false;
            }
            return true;
        }

        function processFormSubmission(form) {
            const notification = notify({
                type: 'info',
                title: 'Processing',
                message: 'Submitting your deposit...',
                duration: 2000
            });

            // Small delay to ensure UI updates
            setTimeout(() => {
                try {
                    form.submit();
                    notification?.hide();
                } catch (submitError) {
                    console.error('Form submission failed:', submitError);
                    showErrorNotification();
                }
            }, 350);
        }

        function showErrorNotification() {
            notify({
                type: 'error',
                title: 'Error',
                message: 'An unexpected error occurred',
                duration: 3000
            });
        }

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
                        message: 'Number copied to clipboard',
                        duration: 3000
                    });

                    // Visual feedback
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

        // Initialize the form
        initializeDepositForm();

        // Make copyToClipboard available globally
        window.copyToClipboard = copyToClipboard;
    });

    // Ensure notify function exists
    if (typeof notify !== 'function') {
        window.notify = function({
            type,
            title,
            message,
            duration
        }) {
            console.log(`[${type}] ${title}: ${message}`);
            return {
                hide: () => {}
            };
        };
    }
</script>
