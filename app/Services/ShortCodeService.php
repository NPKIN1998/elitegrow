<?php

namespace App\Services;

use App\Enums\UserTransactionType;
use InvalidArgumentException;

class ShortCodeService
{
    private const CHARACTERS = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';

    /**
     * Generate a unique 16-character shortcode that encodes transaction type
     * Example: TR7N5ZQF9N0D3L4X
     */
    public function generateShortcode(UserTransactionType $type): string
    {
        $prefix = $type->prefix(); // e.g., 'D', 'TR', 'WF', etc.

        // Ensure total length = 16 characters
        $remainingLength = 16 - strlen($prefix);
        if ($remainingLength <= 0) {
            throw new InvalidArgumentException("Prefix too long for shortcode.");
        }

        $random = $this->generateRandomString($remainingLength);

        return strtoupper($prefix . $random);
    }

    /**
     * Decode a shortcode back to its transaction type (if possible)
     */
    public function decodeShortcode(string $shortcode): array
    {
        // Sort prefixes by length (to match multi-character like 'TR', 'WF' first)
        $prefixes = collect(UserTransactionType::cases())
            ->mapWithKeys(fn($type) => [$type->prefix() => $type])
            ->sortByDesc(fn($_, $key) => strlen($key));

        foreach ($prefixes as $prefix => $type) {
            if (str_starts_with($shortcode, $prefix)) {
                return [
                    'type' => $type,
                    'prefix' => $prefix,
                    'random_part' => substr($shortcode, strlen($prefix)),
                ];
            }
        }

        throw new InvalidArgumentException("Invalid shortcode prefix: {$shortcode}");
    }

    protected function generateRandomString(int $length): string
    {
        $result = '';
        $maxIndex = strlen(self::CHARACTERS) - 1;

        for ($i = 0; $i < $length; $i++) {
            $result .= self::CHARACTERS[random_int(0, $maxIndex)];
        }

        return $result;
    }
}
