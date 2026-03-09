<?php

namespace App\Http\Controllers\Payments;

use Exception;
use App\Models\User;
use App\Models\Deposit;
use App\Models\Transaction;
use Illuminate\Http\Request;
use App\Enums\TransactionType;
use App\Services\ShortCodeService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Services\Payments\Gateways\PayHeroGateway;

class PayHeroCallbackController extends Controller
{
    public function __construct(private ShortCodeService $shortcodeService) {}

    public function handle(Request $request, PayHeroGateway $gateway)
    {
        $payload = $request->all();
        Log::info('PayHero callback received', $payload);

        $response = $request->input('response', []);

        // Adjust these keys based on actual PayHero response format
        $amount            = (float) ($response['Amount'] ?? 0);
        $phone             = $response['Phone'] ?? null;
        $receiptNumber     = $response['MpesaReceiptNumber'] ?? null;
        $externalReference = $response['ExternalReference'] ?? null;

        if (!$receiptNumber || !$externalReference) {
            return response()->json(['ok' => false, 'message' => 'Invalid callback payload'], 400);
        }

        // Extract user ID from external reference (format: "REF-{timestamp}-{user_id}")
        $refParts = explode('-', $externalReference);
        $userId   = end($refParts);

        $user = User::find($userId);
        if (!$user) {
            Log::error("User with id {$userId} not found from reference {$externalReference}");
            return response()->json(['ok' => false, 'message' => 'User not found'], 404);
        }

        // Prevent duplicate deposits
        if (Deposit::where('transaction', $receiptNumber)->exists()) {
            Log::warning('Duplicate transaction detected', ['receipt' => $receiptNumber]);
            return response()->json(['ok' => true, 'message' => 'Duplicate ignored']);
        }

        try {
            DB::transaction(function () use ($user, $amount, $receiptNumber) {
                // Increment wallet balance
                $user->wallet->increment('balance', $amount);

                // Record deposit
                Deposit::create([
                    'method'      => 'mpesa',
                    'amount'      => $amount,
                    'username'    => $user->username,
                    'transaction' => $receiptNumber,
                    'status'      => 'healthy',
                ]);

                // Record transaction
                $shortcode = $this->shortcodeService->generateShortcode(TransactionType::DEPOSIT);

                Transaction::create([
                    'shortcode' => $shortcode,
                    'type'      => TransactionType::DEPOSIT->value,
                    'amount'    => $amount,
                    'user_id'   => $user->id,
                    'status'    => 'healthy',
                ]);
            });

            Log::info('Payment processed successfully', [
                'user_id' => $user->id,
                'amount'  => $amount,
                'receipt' => $receiptNumber,
            ]);

            return response()->json(['ok' => true, 'message' => 'Payment processed']);
        } catch (Exception $e) {
            Log::error('Payment processing failed', [
                'error'   => $e->getMessage(),
                'payload' => $payload,
            ]);

            return response()->json(['ok' => false, 'message' => 'Server error'], 500);
        }
    }
}
