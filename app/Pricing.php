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
     * What a contingent of the given size consists of: the largest package that fits into it, plus the hours on top.
     *
     * @return array{name: string, extra: int, duration: string, months: int}
     */
    public static function fit(int $hours): array
    {
        $packages = config('company.packages');
        $base = collect($packages)->last(fn (array $package) => $package['hours'] <= $hours) ?? $packages[0];

        return [
            'name' => $base['name'],
            'extra' => max(0, $hours - $base['hours']),
            'duration' => $base['duration'],
            'months' => (int) ceil($hours / config('company.project_hours_per_month')),
        ];
    }
}
