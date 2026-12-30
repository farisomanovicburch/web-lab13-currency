<?php
namespace App;

class ExchangeRates
{
    /**
     * Turns the raw Frankfurter API response into a small, predictable array.
     */
    public static function summarize(array $raw, array $targets = ['USD', 'GBP', 'CHF', 'JPY']): array
    {
        if (!isset($raw['base'], $raw['date'], $raw['rates']) || !is_array($raw['rates'])) {
            throw new \InvalidArgumentException('Unexpected API response structure.');
        }

        $rates = [];
        foreach ($targets as $code) {
            $code = strtoupper($code);
            if (isset($raw['rates'][$code]) && is_numeric($raw['rates'][$code])) {
                $rates[$code] = round((float) $raw['rates'][$code], 4);
            }
        }

        return [
            'base'  => (string) $raw['base'],
            'date'  => (string) $raw['date'],
            'rates' => $rates,
        ];
    }

    /**
     * Pure helper to convert an amount using a summarized rates array.
     */
    public static function convert(float $amount, string $target, array $rates): float
    {
        $code = strtoupper($target);
        if (!isset($rates[$code])) {
            throw new \InvalidArgumentException("Unknown target currency: {$code}");
        }
        return round($amount * $rates[$code], 2);
    }
}