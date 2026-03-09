<?php

namespace App\Http\Controllers\Payments;

use App\Http\Controllers\Controller;
use App\Services\DepositService;
use App\Services\ShortCodeService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class DepositController extends Controller
{
    public function __construct(private ShortCodeService $shortcodeService) {}

    public function index(): View
    {
        $user = Auth::user();

        return view('user.wallet.deposit.index');
    }

    public function store(Request $request, DepositService $depositService)
    {
        $validated = $request->validate([
            'phone' => ['required', 'string', 'regex:/^(7|1)\d{8}$/'],
            'amount' => ['required', 'numeric', 'min:1', 'max:100000'], // Add max limit
        ]);

        $phone = '+254' . ltrim($validated['phone'], '0');
        $amount = (float) $validated['amount'];

        try {
            $resp = $depositService->initiateDeposit($phone, $amount);

            if (! $resp['ok']) {
                $message = $resp['message'] ?? 'Unable to process deposit, please try again.';

                return back()->with('toast', [
                    'type' => 'error',
                    'title' => 'Deposit Failed',
                    'message' => $message,
                ]);
            }

            return back()->with('toast', [
                'type' => 'success',
                'title' => 'Payment Initiated',
                'message' => 'Check your phone to complete the payment.',
            ]);
        } catch (Exception $e) {
            Log::error('Deposit initiation failed', [
                'phone' => $phone,
                'amount' => $amount,
                'error' => $e->getMessage(),
            ]);

            return back()->with('toast', [
                'type' => 'error',
                'title' => 'System Error',
                'message' => 'Service temporarily unavailable. Please try again later.',
            ]);
        }
    }
}
