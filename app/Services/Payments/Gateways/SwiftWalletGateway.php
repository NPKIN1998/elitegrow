<?php

namespace App\Services\Payments\Gateways;

use App\Services\Payments\PaymentGatewayInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SwiftWalletGateway implements PaymentGatewayInterface
{
    protected string $endpoint;

    protected string $apiKey;

    protected ?string $callbackUrl;

    protected string $channel_id;

    public function __construct()
    {
        $this->endpoint = config('swiftwallet.endpoint');
        $this->apiKey = config('swiftwallet.api_key');
        $this->callbackUrl = config('swiftwallet.callback_url');
        $this->channel_id = config('swiftwallet.channel_id');

        // Basic validation

        if (! $this->endpoint || ! $this->apiKey) {
            throw new \RuntimeException('SwiftWallet API credentials not configured.');
        }
    }

    public function initiateStkPush(string $phone, float $amount, string $reference, ?string $customerName = null, ?string $callbackUrl = null): array
    {
        Log::info('The phone number:'.$phone);
        $user = Auth::user();
        $customerName = Auth::check() ? $user->username : 'Customer';
        $referenceWithUser = $reference.'_'.($user->id);
        Log::info('SwiftWallet STK Push', [
            'phone' => $phone,
            'amount' => $amount,
            'reference' => $reference,
            'referenceWithUser' => $referenceWithUser,
            'customer' => $customerName,
        ]);

        try {
            $payload = [
                'amount' => (int) round($amount),
                'phone_number' => $phone,
                'external_reference' => $referenceWithUser,
                'channel_id' => $this->channel_id,
                'customer_name' => $customerName, // Auth::user()->username
                'callback_url' => $this->callbackUrl,
            ];

            Log::info('SwiftWallet STK Push request', $payload);

            $resp = Http::withToken($this->apiKey)
                ->timeout(30) // Increased timeout for mobile payments
                ->retry(2, 100) // Retry twice with 100ms delay
                ->post($this->endpoint, $payload);

            if (! $resp->successful()) {
                Log::warning('SwiftWallet API request failed', [
                    'status' => $resp->status(),
                    'response' => $resp->body(),
                    'payload' => $payload,
                ]);
            }

            $body = $resp->json();

            return [
                'ok' => $resp->successful(),
                'external_reference' => $body['external_reference'] ?? ($body['reference'] ?? null),
                'message' => $body['message'] ?? ($resp->successful() ? 'STK push sent' : 'Failed to send STK push'),
                'raw' => $body,
            ];

        } catch (\Exception $e) {
            Log::error('SwiftWallet STK push error', [
                'exception' => $e->getMessage(),
                'phone' => $phone,
                'amount' => $amount,
                'reference' => $reference,
            ]);

            return [
                'ok' => false,
                'external_reference' => null,
                'message' => 'Payment service temporarily unavailable',
                'raw' => ['error' => $e->getMessage()],
            ];
        }
    }

    public function verifyCallback(array $payload): bool
    {
        if (! isset($payload['result'])) {
            Log::warning('SwiftWallet callback missing result field', ['payload' => $payload]);

            return false;
        }

        $requiredFields = ['Amount', 'Phone', 'MpesaReceiptNumber', 'external_reference'];

        foreach ($requiredFields as $field) {
            if (! isset($payload['result'][$field]) && ! isset($payload[$field])) {
                Log::warning('SwiftWallet callback missing required field', [
                    'missing_field' => $field,
                    'payload' => $payload,
                ]);

                return false;
            }
        }

        return true;
    }

    public function normalizeCallback(array $payload): array
    {
        $result = $payload['result'] ?? [];

        $status = strtoupper($payload['status'] ?? 'PENDING');

        $normalizedStatus = match ($status) {
            'SUCCESS', 'COMPLETED' => 'SUCCESS',
            'FAILED', 'CANCELLED' => 'FAILED',
            default => 'PENDING'
        };

        return [
            'amount' => (float) ($result['Amount'] ?? 0),
            'phone' => $result['Phone'] ?? null,
            'receipt' => $result['MpesaReceiptNumber'] ?? ($payload['transaction_id'] ?? null),
            'external_reference' => $payload['external_reference'] ?? null,
            'status' => $normalizedStatus,
            'raw' => $payload,
        ];
    }

    public function checkTransactionStatus(string $reference): array
    {
        return ['status' => 'PENDING'];
    }
}
