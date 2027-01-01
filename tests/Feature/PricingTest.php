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

it('names the largest package that fits into a contingent and the hours on top', function (int $hours, string $name, int $extra) {
    expect(Pricing::fit($hours))->toMatchArray(['name' => $name, 'extra' => $extra]);
})->with([
    'exactly the smallest' => [40, 'Landing Page', 0],
    'between two packages' => [75, 'Landing Page', 35],
    'exactly the middle one' => [80, 'Business-Website', 0],
    'beyond the largest' => [200, 'Shop, Portal oder Webanwendung', 80],
    'below the smallest' => [10, 'Landing Page', 0],
]);

it('prices a package as its hours times the hourly rate', function () {
    foreach (config('company.packages') as $package) {
        expect($package['price'])->toBe($package['hours'] * config('company.hourly_rate'))
            ->and($package['duration'])->toContain($package['weeks'][0].'–'.$package['weeks'][1]);
    }
});

it('explains on the prices page what net means for one hour', function () {
    $this->get('/preise')
        ->assertSee("125\u{00A0}€ netto", false)
        ->assertSee("23,75\u{00A0}€", false)
        ->assertSee("148,75\u{00A0}€", false)
        ->assertSee('vorsteuerabzugsberechtigt')
        ->assertSee('Kleinunternehmer');
});

// The calculator is drawn on the server for 80 hours, so it says something without JavaScript too.
it('shows a complete example calculation without JavaScript', function (string $uri) {
    $this->get($uri)
        ->assertSee('<span x-text="hours">80</span> Stunden × 125', false)
        ->assertSee("10.000\u{00A0}€", false)
        ->assertSee("1.900\u{00A0}€", false)
        ->assertSee("11.900\u{00A0}€", false)
        ->assertSee('href="/kontakt?stunden=80"', false)
        ->assertSee('.needs-js { display: none', false);
})->with(['/', '/preise']);

it('answers the question what net means in the FAQ and on the home page', function () {
    $netto = Faqs::all()['netto'];

    expect($netto['answer'])->toContain("148,75\u{00A0}€")->toContain('Vorsteuer');

    $this->get('/faq')->assertSee($netto['question'], false);
    $this->get('/')->assertSee($netto['question'], false);
});

it('gives every FAQ entry a known category', function () {
    foreach (Faqs::all() as $entry) {
        expect(array_keys(Faqs::categories()))->toContain($entry['category']);
    }
});
