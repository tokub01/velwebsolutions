<?php

use App\Faqs;
use App\Pricing;

// All amounts on the site come from these helpers, so what a visitor reads is what an invoice would say.
it('writes euro amounts the German way, with cents only when there are any', function (int|float $amount, string $text) {
    expect(Pricing::euro($amount))->toBe($text);
})->with([
    [125, "125\u{00A0}€"],
    [148.75, "148,75\u{00A0}€"],
    [17850, "17.850\u{00A0}€"],
    [1900.0, "1.900\u{00A0}€"],
    [0.5, "0,50\u{00A0}€"],
]);

it('adds value added tax to a net amount', function () {
    expect(Pricing::tax(125))->toBe(23.75)
        ->and(Pricing::gross(125))->toBe(148.75)
        ->and(Pricing::gross(10000))->toBe(11900.0);

    config(['company.vat_percent' => 21]);

    expect(Pricing::gross(125))->toBe(151.25);
});

it('splits a price into 30, 40 and 30 percent', function (int $price, array $amounts) {
    $parts = Pricing::instalments($price);

    expect(array_column($parts, 'percent'))->toBe([30, 40, 30])
        ->and(array_column($parts, 'amount'))->toEqual($amounts);
})->with([
    'Onepager' => [1500, [450, 600, 450]],
    'Firmenwebsite' => [3000, [900, 1200, 900]],
    'Firmenwebsite Plus' => [5000, [1500, 2000, 1500]],
]);

it('lets the instalments add up to the price even when a share has fractions of a cent', function () {
    $parts = Pricing::instalments(100.01);

    expect(round(array_sum(array_column($parts, 'amount')), 2))->toBe(100.01);
});

it('names the smallest package with room for the pages', function (int $pages, ?string $name) {
    expect(Pricing::packageFor($pages)['name'] ?? null)->toBe($name);
})->with([
    'a single page' => [1, 'Onepager'],
    'two pages' => [2, 'Firmenwebsite'],
    'as many as the middle one holds' => [5, 'Firmenwebsite'],
    'one more' => [6, 'Firmenwebsite Plus'],
    'as many as the largest holds' => [10, 'Firmenwebsite Plus'],
    'beyond all packages' => [11, null],
]);

it('prices a package as its hours times the hourly rate', function () {
    foreach (config('company.packages') as $package) {
        expect($package['price'])->toBe($package['hours'] * config('company.hourly_rate'));
    }
});

// The label names the span in weeks; the time scale next to it has to draw the same span.
it('draws each duration as its label names it', function () {
    foreach (config('company.packages') as $package) {
        expect(preg_match('/(\d+)–(\d+) Wochen/u', $package['duration'], $weeks))->toBe(1)
            ->and($package['weeks'])->toBe([(int) $weeks[1], (int) $weeks[2]]);
    }
});

it('never promises a package faster than the monthly project hours allow', function () {
    foreach (config('company.packages') as $package) {
        $weeksNeeded = $package['hours'] / config('company.project_hours_per_month') * 52 / 12;

        expect($package['weeks'][0])->toBeGreaterThanOrEqual((int) ceil($weeksNeeded), $package['name']);
    }
});

it('explains on the prices page what net means for a package', function () {
    $this->get('/preise')
        ->assertSee("3.000\u{00A0}€ netto", false)
        ->assertSee("570\u{00A0}€", false)
        ->assertSee("3.570\u{00A0}€", false)
        ->assertSee('vorsteuerabzugsberechtigt')
        ->assertSee('Kleinunternehmer');
});

// The package finder is drawn on the server for five pages, so it says something without JavaScript too.
it('shows a complete example in the package finder without JavaScript', function (string $uri) {
    $this->get($uri)
        ->assertSee('<span class="font-bold text-ink" x-text="fit?.name">Firmenwebsite</span>', false)
        ->assertSee("570\u{00A0}€", false)
        ->assertSee("3.570\u{00A0}€", false)
        ->assertSee('href="/kontakt?paket=firmenwebsite"', false)
        ->assertSee('.needs-js { display: none', false);
})->with(['/', '/preise', '/ratgeber/was-kostet-eine-website']);

it('answers the question what net means in the FAQ and on the home page', function () {
    $netto = Faqs::all()['netto'];

    expect($netto['answer'])->toContain("3.570\u{00A0}€")->toContain('Vorsteuer');

    $this->get('/faq')->assertSee($netto['question'], false);
    $this->get('/')->assertSee($netto['question'], false);
});

it('gives every FAQ entry a known category', function () {
    foreach (Faqs::all() as $entry) {
        expect(array_keys(Faqs::categories()))->toContain($entry['category']);
    }
});
