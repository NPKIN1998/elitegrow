<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\User;
use App\Models\Withdrawal;
use Illuminate\Http\Request;
use App\Models\UserTransaction;
use App\Services\WithdrawalService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\StoreWithdrawalRequest;

class WithdrawalController extends Controller
{
    public function __construct(private WithdrawalService $withdrawalService) {}
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        // Get only withdrawals belonging to the authenticated user
        $withdrawals = Withdrawal::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->paginate(5);
        return view('user/wallet/withdrawal/index', compact('withdrawals'));
    }



    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreWithdrawalRequest $request)
    {
        Log::info('🚀 WithdrawalController@store called', $request->validated());

        $user = Auth::user();
        $validated = $request->validated();

        // 🏦 Get currency rate based on user country
        $countryCode = strtoupper($user->country ?? 'KE');
        $rates = config('currency.rates');
        $rate = $rates[$countryCode]['rate'] ?? 1;
        $symbol = $rates[$countryCode]['symbol'] ?? 'KSh';

        // 💱 Convert local to KES (base currency)
        $amountLocal = $validated['amount'];
        $amountKes = $amountLocal / $rate;

        // 🧮 Check balance in KES
        $userBalanceKes = $user->wallet->balance;

        if ($userBalanceKes < $amountKes) {
            return back()->with([
                'toast' => [
                    'type' => 'error',
                    'title' => 'Insufficient Balance',
                    'message' => sprintf(
                        'Your balance (KSh %.2f) is not enough to withdraw %s %.2f.',
                        $userBalanceKes,
                        $symbol,
                        $amountLocal
                    ),
                ],
            ]);
        }

        try {
            // ✅ Create withdrawal using service
            $this->withdrawalService->createWithdrawal([
                'method' => $validated['method'],
                'amount' => $amountKes,  // store amount in KES (base)
                'phone'  => $validated['phone'],
            ], $user);

            Log::info('💰 Withdrawal successfully initiated', [
                'user_id' => $user->id,
                'amount_kes' => $amountKes,
                'amount_local' => $amountLocal,
                'rate' => $rate,
            ]);

            return redirect()->route('withdraw')->with([
                'toast' => [
                    'type' => 'success',
                    'title' => 'Withdrawal Request Submitted',
                    'message' => sprintf(
                        'Your withdrawal of %s %.2f is being processed.',
                        $symbol,
                        $amountLocal
                    ),
                ],
            ]);
        } catch (Exception $e) {
            Log::error('❌ Withdrawal failed', [
                'user_id' => $user->id,
                'error' => $e->getMessage(),
            ]);

            return back()->with([
                'toast' => [
                    'type' => 'error',
                    'title' => 'Withdrawal Failed',
                    'message' => 'An error occurred while processing your withdrawal. Please try again later.',
                ],
            ]);
        }
    }

    public function handle(Request $request)
    {
        Log::info('PayHero Callback Received', $request->all());

        // Extract data from the nested response structure
        $responseData = $request->input('response');

        if (!$responseData) {
            Log::error('Missing response data in callback', $request->all());
            return response()->json(['error' => 'Missing response data'], 400);
        }

        $externalRef = $responseData['ExternalReference'] ?? null;
        $status = $responseData['Status'] ?? null;
        $resultCode = $responseData['ResultCode'] ?? null;
        $resultDesc = $responseData['ResultDesc'] ?? null;
        $mpesaReceipt = $responseData['MpesaReceiptNumber'] ?? null;
        $amount = $responseData['Amount'] ?? null;

        if (!$externalRef) {
            Log::error('Missing ExternalReference in callback response', $responseData);
            return response()->json(['error' => 'Missing ExternalReference'], 400);
        }

        // Extract cashout ID from external reference (CASHOUT64 → 64)
        $cashoutId = (int) str_replace('CASHOUT', '', $externalRef);

        if (!$cashoutId) {
            Log::error('Invalid ExternalReference format', [
                'ExternalReference' => $externalRef,
                'extracted_id' => $cashoutId
            ]);
            return response()->json(['error' => 'Invalid ExternalReference format'], 400);
        }

        $cashout = Withdrawal::find($cashoutId);

        if (!$cashout) {
            Log::error("Cashout not found for callback", [
                'ExternalReference' => $externalRef,
                'cashout_id' => $cashoutId
            ]);
            return response()->json(['error' => 'Cashout not found'], 404);
        }

        Log::info('Found cashout for callback', [
            'cashout_id' => $cashout->id,
            'current_status' => $cashout->status,
            'callback_status' => $status,
            'result_code' => $resultCode
        ]);

        // Determine status based on the actual callback data
        // From your log: Status = "Success", ResultCode = 0
        $isSuccess = (
            $status === 'Success' &&
            $resultCode === 0
        );

        $newStatus = $isSuccess ? 'approved' : 'failed';

        // Update cashout with ALL the callback data
        $cashout->update([
            'status' => $newStatus,
        ]);

        Log::info('Cashout updated from callback', [
            'cashout_id' => $cashout->id,
            'old_status' => $cashout->getOriginal('status'),
            'new_status' => $newStatus,
            'mpesa_receipt' => $mpesaReceipt,
            'result_code' => $resultCode
        ]);

        // Update user transaction
        $user = User::find($cashout->user_id);

        if ($user) {
            $transaction = UserTransaction::where('user_id', $user->id)
                ->where('type', 'withdrawal')
                ->where('amount', $cashout->amount + $cashout->charge)
                ->latest()
                ->first();

            if ($transaction) {
                $transaction->update([
                    'status' => $isSuccess ? 'approved' : 'failed',
                ]);

                Log::info('Transaction updated from callback', [
                    'transaction_id' => $transaction->id,
                    'new_status' => $isSuccess ? 'healthy' : 'failed',
                    'mpesa_receipt' => $mpesaReceipt
                ]);
            } else {
                Log::warning('Transaction not found for cashout', [
                    'cashout_id' => $cashout->id,
                    'user_id' => $user->id,
                    'expected_amount' => $cashout->amount + $cashout->charge
                ]);
            }
        } else {
            Log::error("User not found for cashout", [
                'cashout_id' => $cashout->id,
                'user_id' => $cashout->user_id
            ]);
        }

        return response()->json(['success' => true]);
    }
}
