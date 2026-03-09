<?php

namespace App\Http\Controllers\Payments;

use Exception;
use App\Models\User;
use App\Models\Deposit;
use Illuminate\Http\Request;
use App\Models\UserTransaction;
use App\Enums\UserTransactionType;
use App\Services\ShortCodeService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Services\Payments\Gateways\SwiftWalletGateway;

class SwiftWalletCallbackController extends Controller
{
    public function __construct(private ShortCodeService $shortcodeService) {}

    public function handle(Request $request, SwiftWalletGateway $gateway)
    {
        $payload = $request->all();

        Log::info('=== SWIFTWALLET CALLBACK RECEIVED ===', [
            'url' => $request->fullUrl(),
            'headers' => $request->headers->all(),
            'payload' => $payload,
            'ip' => $request->ip(),
        ]);

        try {
            // Verify callback contains required fields
            if (! $gateway->verifyCallback($payload)) {
                Log::warning('SwiftWallet callback verification failed', ['payload' => $payload]);

                return response()->json(['ok' => false, 'message' => 'Invalid callback'], 400);
            }

            // Normalize payload
            $data = $gateway->normalizeCallback($payload);

            // The userId
            $externalReference = $payload['external_reference'] ?? null;
            $user = null;

            if ($externalReference) {
                // extract the user ID from the reference (after last _)
                if (preg_match('/_(\d+)$/', $externalReference, $matches)) {
                    $userId = (int) $matches[1];
                    $user = User::find($userId);
                }
            }

            if (! $user) {
                Log::warning('User not found for SwiftWallet callback', ['reference' => $externalReference, 'phone' => $payload['result']['Phone'] ?? null]);

                return false;
            }

            // Format incoming phone number
            // $formattedPhone = $this->formatPhoneNumber($data['phone'] ?? '');

            // if (! $formattedPhone) {
            //     Log::warning('SwiftWallet callback phone number invalid', ['phone' => $data['phone']]);

            //     return response()->json(['ok' => false, 'message' => 'Invalid phone number'], 400);
            // }

            // // Find user by formatted phone number
            // $user = User::where('phone', $formattedPhone)->first();

            // if (! $user) {
            //     Log::warning('User not found for SwiftWallet callback', ['phone' => $formattedPhone]);

            //     return response()->json(['ok' => false, 'message' => 'User not found'], 404);
            // }

            // Save deposit and transaction inside a DB transaction
            DB::transaction(function () use ($user, $data) {
                // Increment user wallet
                $user->wallet->update([
                    'balance' => $user->wallet->balance + $data['amount'],
                    'deposits' => $user->wallet->deposits + $data['amount'],
                ]);


                // Create deposit record
                Deposit::create([
                    'user_id' => $user->id,
                    'method' => 'swiftwallet',
                    'amount' => $data['amount'],
                    'username' => $user->username,
                    'country' => $user->country,
                    'phone' => $user->phone,
                    'transaction' => $data['receipt'] ?? $data['external_reference'],
                    'status' => $data['status'] === 'SUCCESS' ? 'healthy' : 'failed',
                ]);

                // Create deposit record
                // Deposit::create([
                //     'user_id' => $user->id,
                //     'method' => 'swiftwallet',
                //     'amount' => $data['amount'],
                //     'username' => $user->username,
                //     'transaction' => $data['receipt'] ?? $data['external_reference'],
                //     'status' => $data['status'] === 'SUCCESS' ? 'healthy' : 'failed',
                // ]);

                // Create transaction record
                $shortcode = $this->shortcodeService->generateShortcode(UserTransactionType::DEPOSIT);

                UserTransaction::create([
                    'shortcode' => $shortcode,
                    'type' => UserTransactionType::DEPOSIT->value,
                    'amount' => $data['amount'],
                    'user_id' => $user->id,
                    'status' => $data['status'] === 'SUCCESS' ? 'healthy' : 'failed',
                ]);
            });

            Log::info('SwiftWallet payment processed successfully', [
                'user_id' => $user->id,
                'amount' => $data['amount'],
                'receipt' => $data['receipt'] ?? $data['external_reference'],
            ]);

            return response()->json(['ok' => true, 'message' => 'Payment processed']);
        } catch (Exception $e) {
            Log::error('SwiftWallet payment processing failed', [
                'error' => $e->getMessage(),
                'payload' => $payload,
            ]);

            return response()->json(['ok' => false, 'message' => 'Server error'], 500);
        }
    }

    /**
     * Format incoming phone numbers to local standard (07xxxxxxx / 01xxxxxxx)
     */
    public function formatPhoneNumber(string $phone): ?string
    {
        // Remove any non-digit characters
        $clean = preg_replace('/\D+/', '', $phone);

        // If starts with 2547 or 2541, replace 254 with 0
        if (preg_match('/^254(7|1)\d{8}$/', $clean)) {
            return '0' . substr($clean, 3); // 254112345678 -> 0112345678
        }

        // Already local format 07xxxxxxx or 01xxxxxxx
        if (preg_match('/^(07|01)\d{8}$/', $clean)) {
            return $clean;
        }

        // Invalid format
        return null;
    }
}
