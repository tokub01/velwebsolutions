<?php

namespace App;

/**
 * Money on the pages: every amount that is shown is formatted and taxed here, from the values in config/company.php.
 */
class Pricing
{
    /** A euro amount written the German way, with cents only when there are any: "5.000 €", "148,75 €". */
    public static function euro(int|float $amount): string
    {
        $decimals = fmod(round($amount, 2), 1.0) === 0.0 ? 0 : 2;

        return number_format($amount, $decimals, ',', '.')."\u{00A0}€";
    }

    /** The value added tax on a net amount. */
    public static function tax(int|float $net): float
    {
        return round($net * config('company.vat_percent') / 100, 2);
    }

    /** What is on the invoice: the net amount plus value added tax. */
    public static function gross(int|float $net): float
    {
        return round($net + self::tax($net), 2);
    }

    /**
     * What the instalments of a price come to, in the order they fall due. The last one takes what rounding leaves, so
     * they always add up to the price.
     *
     * @return list<array{percent: int, label: string, when: string, amount: float}>
     */
    public static function instalments(int|float $price): array
    {
        $parts = config('company.instalments');
        $paid = 0.0;

        foreach ($parts as $index => $part) {
            $amount = $index === array_key_last($parts) ? round($price - $paid, 2) : round($price * $part['percent'] / 100, 2);
            $parts[$index]['amount'] = $amount;
            $paid += $amount;
        }

        return $parts;
    }

    /**
     * The smallest package with room for that many pages, or null when even the largest one has not.
     *
     * @return array{key: string, name: string, price: int, pages: int, duration: string}|null
     */
    public static function packageFor(int $pages): ?array
    {
        return collect(config('company.packages'))->first(fn (array $package) => $package['pages'] >= $pages);
    }
}
