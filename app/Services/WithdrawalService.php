<?php

namespace App\Services;

use Exception;
use App\Models\Withdrawal;
use App\Models\UserTransaction;
use App\Events\WithdrawalCreated;
use App\Enums\UserTransactionType;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class WithdrawalService
{
    public function __construct(private ShortCodeService $shortcodeService) {}

    /**
     * Create withdrawal, deduct wallet, send API, and log transaction
     */
    public function createWithdrawal(array $data, $user): Withdrawal
    {
        return DB::transaction(function () use ($data, $user) {

            // ✅ Ensure wallet balance is sufficient
            if ($user->wallet->balance < $data['amount']) {
                throw new Exception('Insufficient wallet balance.');
            }

            // ✅ Deduct amount from wallet
            $user->wallet->decrement('balance', $data['amount']);

            // ✅ Compute 10% charge and net amount
            $chargeKes = round($data['amount'] * 0.10, 2);
            $netAmountKes = $data['amount'] - $chargeKes;

            // ✅ Create withdrawal record
            $withdrawal = Withdrawal::create([
                'user_id'     => $user->id,
                'username'    => $user->username,
                'country'     => $user->country ?? 'KE',
                'phone'       => $this->formatPhone($data['phone']),
                'amount'      => $netAmountKes,
                'charge'      => $chargeKes,
                'method'      => $data['method'],
                'transaction' => strtoupper('WD' . uniqid()),
                'status'      => 'pending',
            ]);

            Log::info('💸 Withdrawal created', [
                'withdrawal_id' => $withdrawal->id,
                'user_id' => $user->id,
                'gross' => $data['amount'],
                'charge' => $chargeKes,
                'net' => $netAmountKes,
            ]);

            // ✅ Send to PayHero API
            $this->sendToPayHero($withdrawal);

            // ✅ Record transaction
            $shortcode = $this->shortcodeService->generateShortcode(UserTransactionType::WITHDRAWAL);

            UserTransaction::create([
                'shortcode' => $shortcode,
                'user_id'   => $user->id,
                'type'      => 'withdrawal',
                'amount'    => $data['amount'],
                'status'    => 'pending',
            ]);

            // ✅ Fire event
            event(new WithdrawalCreated($withdrawal));

            return $withdrawal;
        });
    }


    /**
     * Send withdrawal request to PayHero API
     */
    private function sendToPayHero(Withdrawal $withdrawal): void
    {
        $apiUsername = config('payhero.cashout_api_username');
        $apiPassword = config('payhero.cashout_api_password');
        $apiUrl = config('payhero.cashout_api_url');
        $callbackUrl = config('payhero.cashout_callback_url');
        $channelId = (int) config('payhero.cashout_channel_id');

        $authorization = 'Basic ' . base64_encode("$apiUsername:$apiPassword");

        $networkCode = $withdrawal->method === 'mpesa' ? '63902' : '63903';
        $payload = [
            'external_reference' => 'WITHDRAW' . $withdrawal->id,
            'amount'             => (int) $withdrawal->amount,
            'phone_number'       => $withdrawal->phone,
            'network_code'       => $networkCode,
            'channel'            => 'mobile',
            'channel_id'         => $channelId,
            'callback_url'       => $callbackUrl,
        ];

        Log::debug('📤 Sending PayHero withdrawal request', [
            'url' => $apiUrl,
            'payload' => $payload,
        ]);

        try {
            $response = Http::withHeaders([
                'Authorization' => $authorization,
                'Content-Type'  => 'application/json',
            ])->post($apiUrl, $payload);

            Log::debug('📥 PayHero response', [
                'status' => $response->status(),
                'body'   => $response->body(),
                'json'   => $response->json(),
            ]);

            if ($response->failed()) {
                Log::error('❌ PayHero withdrawal failed', [
                    'withdrawal_id' => $withdrawal->id,
                    'response' => $response->body(),
                ]);
            }
        } catch (\Throwable $e) {
            Log::error('🚨 PayHero API Exception', [
                'withdrawal_id' => $withdrawal->id,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Normalize phone numbers (e.g. 2547XXXXXXXX)
     */
    private function formatPhone(string $phone): string
    {
        $phone = preg_replace('/\D+/', '', $phone);

        if (preg_match('/^(?:\+?254)(\d{9})$/', $phone, $m)) {
            return '254' . $m[1];
        }

        if (preg_match('/^(0)(7\d{8}|1\d{8})$/', $phone, $m)) {
            return '254' . $m[2];
        }

        if (preg_match('/^254(7\d{8}|1\d{8})$/', $phone)) {
            return $phone;
        }

        Log::warning('⚠️ Unrecognized phone format', ['phone' => $phone]);
        return $phone;
    }
}
