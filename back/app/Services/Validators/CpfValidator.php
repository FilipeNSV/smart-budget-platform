<?php

namespace App\Services\Validators;

class CpfValidator
{
    /**
     * Validate a CPF number.
     */
    public static function isValid(?string $value): bool
    {
        $cpf = preg_replace('/\D/', '', (string) $value);

        if (strlen($cpf) !== 11) {
            return false;
        }

        if (preg_match('/^(\d)\1{10}$/', $cpf)) {
            return false;
        }

        for ($digitPosition = 9; $digitPosition < 11; $digitPosition++) {
            $sum = 0;

            for ($index = 0; $index < $digitPosition; $index++) {
                $sum += (int) $cpf[$index] * (($digitPosition + 1) - $index);
            }

            $remainder = ($sum * 10) % 11;
            $calculatedDigit = $remainder === 10 ? 0 : $remainder;

            if ((int) $cpf[$digitPosition] !== $calculatedDigit) {
                return false;
            }
        }

        return true;
    }

    /**
     * Normalize a CPF value keeping only digits.
     */
    public static function normalize(?string $value): string
    {
        return preg_replace('/\D/', '', (string) $value);
    }
}
