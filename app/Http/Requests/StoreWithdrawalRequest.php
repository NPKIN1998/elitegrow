<?php

namespace App\Http\Requests;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Http\FormRequest;

class StoreWithdrawalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        Log::info('💡 CashoutRequest triggered');

        $user = Auth::user();
        $countryCode = strtoupper($user->country ?? 'KE');
        $rates = config('currency.rates');
        $rate = $rates[$countryCode]['rate'] ?? 1;
        $minAmountLocal = ($rates[$countryCode]['min_amount'] ?? 100) * $rate;

        return [
            'amount' => [
                'required',
                'numeric',
                'min:' . $minAmountLocal,
                function ($attribute, $value, $fail) use ($user, $rate) {
                    $balanceLocal = $user->wallet->balance * $rate;
                    if ($value > $balanceLocal) {
                        $fail('Insufficient balance for this withdrawal.');
                    }
                },
            ],
            'method' => 'required|string|max:255',
            'phone' => [
                'required',
                'string',
                'max:20',
                function ($attribute, $value, $fail) use ($user) {
                    $countryCode = strtoupper($user->country_code ?? $user->country ?? 'KE');
                    if (!$this->isValidPhoneForCountry($value, $countryCode)) {
                        $fail('Please enter a valid phone number for your country.');
                    }
                },
            ],
        ];
    }

    protected function getMinimumAmountForCountry(string $countryCode): float
    {
        $rates = config('currency.rates');
        if (!isset($rates[$countryCode])) {
            $countryCode = 'KE'; // fallback
        }

        return $rates[$countryCode]['min_amount'] ?? 100;
    }

    protected function isValidPhoneForCountry(string $phone, string $countryCode): bool
    {
        $patterns = [
            'KE' => '/^(?:\+?254|0)[17]\d{8}$/',
            'UG' => '/^(?:\+?256|0)[0-9]{9}$/',
            'TZ' => '/^(?:\+?255|0)[0-9]{9}$/',
            'RW' => '/^(?:\+?250|0)[7]\d{8}$/',
            'ZM' => '/^(?:\+?260|0)[97]\d{8}$/',
            'NG' => '/^(?:\+?234|234|0)[789][01]\d{8}$/',
            'GH' => '/^(?:\+?233|0)[23][0-9]{8}$/',
            'BI' => '/^(?:\+?257|0)[6-7]\d{7}$/',
        ];

        $pattern = $patterns[$countryCode] ?? '/^\+?[0-9]{8,15}$/';
        return (bool) preg_match($pattern, $phone);
    }
}
