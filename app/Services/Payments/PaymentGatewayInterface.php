<?php

namespace App\Services\Payments;

interface PaymentGatewayInterface
{
   /**
    * Initiate a payment (STK push) with the provider.
    *
    * Return an array that contains at least:
    * - `ok` (bool)
    * - `external_reference` (string|null)
    * - `raw` => raw provider response
    */
    public function initiateStkPush(string $phone, float $amount, string $reference, string $callbackUrl = null,  string $customerName = null): array;


    /**
    * Optional: verify a provider callback payload / signature if applicable
    */
    public function verifyCallback(array $payload): bool;
}
