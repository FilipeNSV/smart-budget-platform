<?php

namespace App\Services\Validators;

class CnpjValidator
{
    /**
     * Validate a CNPJ number.
     */
    public static function isValid(?string $value): bool
    {
        $cnpj = preg_replace('/\D/', '', (string) $value);

        if (strlen($cnpj) !== 14) {
            return false;
        }

        if (preg_match('/^(\d)\1{13}$/', $cnpj)) {
            return false;
        }

        $firstWeights = [5, 4, 3, 2, 9, 8, 7, 6, 5, 4, 3, 2];
        $secondWeights = [6, 5, 4, 3, 2, 9, 8, 7, 6, 5, 4, 3, 2];

        $firstDigit = self::calculateDigit(substr($cnpj, 0, 12), $firstWeights);
        $secondDigit = self::calculateDigit(substr($cnpj, 0, 12).$firstDigit, $secondWeights);

        return
            (int) $cnpj[12] === $firstDigit &&
            (int) $cnpj[13] === $secondDigit;
    }

    /**
     * Normalize a CNPJ value keeping only digits.
     */
    public static function normalize(?string $value): string
    {
        return preg_replace('/\D/', '', (string) $value);
    }

    /**
     * Calculate a CNPJ verification digit.
     */
    private static function calculateDigit(string $value, array $weights): int
    {
        $sum = 0;

        foreach ($weights as $index => $weight) {
            $sum += (int) $value[$index] * $weight;
        }

        $remainder = $sum % 11;

        return $remainder < 2 ? 0 : 11 - $remainder;
    }
}
