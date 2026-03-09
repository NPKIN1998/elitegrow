<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Services\Payments\PaymentManager;

class DepositService
{
    protected PaymentManager $paymentManager;

    public function __construct(PaymentManager $paymentManager)
    {
        $this->paymentManager = $paymentManager;
    }
   
    public function initiateDeposit(string $phone, float $amount, string $username = null): array
    {
        $reference   = uniqid('dep_');
        $gateway     = $this->paymentManager->default(); // pick from config/payments.php

                // ✅ FIX: Remove the + sign from phone number
        $formattedPhone = $this->formatPhoneForSwiftWallet($phone);
        // Get username from authenticated user if not provided
        $customerName = $username ?? Auth::user()->username;
        
        Log::info('Phone number formatting debug', [
            'original' => $phone,
            'formatted' => $formattedPhone,
             'username' => $customerName
        ]);
        $phone = $formattedPhone;

        $callbackUrl = route('callback.' . config('payments.default'));

         // Call gateway
        $resp = $gateway->initiateStkPush($phone, $amount, $reference,  $customerName, $callbackUrl);

         return $resp;
    }



     protected function formatPhoneForSwiftWallet(string $phone): string
    {
        // Remove ALL non-digit characters including +
        $cleanPhone = preg_replace('/[^0-9]/', '', $phone);
        
        Log::debug('Phone cleaning process', [
            'input' => $phone,
            'cleaned' => $cleanPhone,
            'length' => strlen($cleanPhone)
        ]);
        
        // If it's 12 digits (254XXXXXXXXX), return as is
        if (strlen($cleanPhone) === 12 && str_starts_with($cleanPhone, '254')) {
            return $cleanPhone;
        }
        
        // If it's 10 digits (07XXXXXXXX), convert to 254
        if (strlen($cleanPhone) === 10 && str_starts_with($cleanPhone, '0')) {
            return '254' . substr($cleanPhone, 1);
        }
        
        // If it's 9 digits (7XXXXXXXX), add 254
        if (strlen($cleanPhone) === 9 && (str_starts_with($cleanPhone, '7') || str_starts_with($cleanPhone, '1'))) {
            return '254' . $cleanPhone;
        }
        
        // Default: return the cleaned number and let API handle validation
        return $cleanPhone;
    }
}
