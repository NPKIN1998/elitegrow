<?php

namespace App\Services\Payments\Gateways;

use App\Services\Payments\PaymentGatewayInterface;
use Illuminate\Support\Facades\Http;

class PayHeroGateway implements PaymentGatewayInterface
{
    protected string $url;

    protected string $auth;

    protected string $callbackUrl;

    protected int $channelId;

    public function __construct()
    {
        $this->url = config('payhero.api_url', 'https://backend.payhero.co.ke/api/v2/payments');
        $this->callbackUrl = config('payhero.callback_url');
        $this->channelId = config('payhero.channel_id', 911);

        $username = config('payhero.api_username');
        $password = config('payhero.api_password');

        if (! $username || ! $password) {
            throw new \RuntimeException('PayHero API credentials not configured.');
        }

        $this->auth = base64_encode("{$username}:{$password}");
    }

    /**
     * Initiate STK Push payment.
     */
    public function initiateStkPush(string $phone, float $amount, string $reference, ?string $customerName = null, ?string $callbackUrl = null): array
    {
        $response = Http::withHeaders([
            'Authorization' => 'Basic '.$this->auth,
            'Content-Type' => 'application/json',
        ])
            ->post($this->url, [
                'amount' => $amount,
                'phone_number' => $phone,
                'channel_id' => $this->channelId,
                'provider' => 'm-pesa',
                'external_reference' => $reference,
                'customer_name' => 'Customer',
                'callback_url' => $callbackUrl ?? $this->callbackUrl,
            ]);

        if ($response->failed()) {
            return [
                'ok' => false,
                'external_reference' => $reference,
                'raw' => $response->body(),
            ];
        }

        return [
            'ok' => true,
            'external_reference' => $reference,
            'raw' => $response->json(),
        ];
    }

    /**
     * Verify callback payload.
     */
    public function verifyCallback(array $payload): bool
    {
        return isset(
            $payload['status'],
            $payload['amount'],
            $payload['phone_number'],
            $payload['receipt_number'],
            $payload['external_reference']
        );
    }

    /**
     * Normalize provider callback payload into unified format.
     */
    public function normalizeCallback(array $payload): array
    {
        return [
            'amount' => (float) $payload['amount'],
            'phone' => $payload['phone_number'],
            'receipt' => $payload['receipt_number'],
            'external_reference' => $payload['external_reference'],
            'status' => strtoupper($payload['status']),
            'raw' => $payload,
        ];
    }
}
