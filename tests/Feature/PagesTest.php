<?php

use App\Pricing;
use Illuminate\Support\Facades\Blade;

/*
 * Smoke tests for the static pages: every route renders inside the shared layout with its own
 * <title>, and the SEO meta (description, robots) is right. What search engines read beyond that is in SeoTest.
 */

dataset('pages', [
    'home' => ['/', 'Websites für Handwerk und Mittelstand | VelWebSolutions', 'Website-Pakete zum Festpreis'],
    'websites' => ['/website-erstellen-lassen', 'Website erstellen lassen zum Festpreis | VelWebSolutions', 'Pakete und Preise'],
    'pflege' => ['/website-pflege', "Website-Pflege für 79\u{00A0}€ im Monat | VelWebSolutions", 'So läuft die Pflege'],
    'preise' => ['/preise', 'Website-Pakete und Preise | VelWebSolutions', 'Zahlung in drei Abschlägen'],
    'ueber-mich' => ['/ueber-mich', 'Tobias Kubina, Laravel-Entwickler | VelWebSolutions', 'Geschäftskritische Systeme'],
    'faq' => ['/faq', 'Fragen zu Website-Kosten und Ablauf | VelWebSolutions', 'Gehört die Website nach dem Launch mir?'],
    'kontakt' => ['/kontakt', 'Kostenloses Erstgespräch anfragen | VelWebSolutions', 'Ihre Anfrage'],
    'impressum' => ['/impressum', 'Impressum | VelWebSolutions', 'DE459259380'],
    'datenschutz' => ['/datenschutz', 'Datenschutz &amp; Compliance | VelWebSolutions', 'Drittanbieter & Hosting'],
    'krefeld' => ['/webdesign-krefeld', 'Webdesign in Krefeld zum Festpreis | VelWebSolutions', 'Ihr Webdesigner aus Krefeld statt Agentur'],
    'website-kosten' => ['/ratgeber/was-kostet-eine-website', 'Was kostet eine Website 2027? | VelWebSolutions', 'So vergleichen Sie Website-Angebote'],
]);

it('renders the page inside the shared layout', function (string $uri, string $title, string $content) {
    $this->get($uri)
        ->assertOk()
        ->assertSee("<title>{$title}</title>", false)
        ->assertSee($content, false)
        ->assertDontSee('Cookie_Einstellungen');
})->with('pages');

// The offer is website packages and their care; nothing of the former, wider offer may stay behind.
it('offers only websites and their care', function (string $uri) {
    $this->get($uri)
        ->assertDontSee('ERP')
        ->assertDontSee('CRM')
        ->assertDontSee('Kontingent')
        ->assertDontSee('App entwickeln')
        ->assertDontSee('href="/leistungen', false);
})->with('pages');

// The site sets no cookies of its own (privacy policy, section 04), so it needs no cookie banner.
it('does not set any cookies', function (string $uri) {
    expect($this->get($uri)->headers->getCookies())->toBeEmpty();
})->with(['/', '/kontakt', '/datenschutz', '/website-pflege', '/ratgeber/was-kostet-eine-website']);

// Pages are the same for every visitor, so the Laravel Cloud edge (Cloudflare) may serve them from its cache
// instead of waking the hibernating app for every crawler hit.
it('lets the edge cache the pages', function (string $uri) {
    $cacheControl = $this->get($uri)->headers->get('Cache-Control');

    expect($cacheControl)
        ->toContain('public')
        ->toContain('s-maxage=3600')
        ->toContain('max-age=300');
})->with(['/', '/preise', '/datenschutz', '/website-erstellen-lassen', '/website-pflege', '/webdesign-krefeld', '/ratgeber/was-kostet-eine-website']);

// The contact page carries a fresh timestamp for the spam check, so no cache may serve an old copy.
it('keeps the contact page out of every cache', function () {
    expect($this->get('/kontakt')->headers->get('Cache-Control'))->toContain('no-store');
});

it('names the current hosting in the privacy policy', function () {
    $this->get('/datenschutz')
        ->assertSee('Hosting (Laravel Cloud)')
        ->assertSee('Laravel Holdings Inc.')
        ->assertSee('Frankfurt am Main')
        ->assertDontSee('Nuxt')
        ->assertDontSee('GA4');
});

// The contact form runs on our own server: no third-party scripts, so no consent and no banner.
it('loads no third-party scripts', function (string $uri) {
    $this->get($uri)
        ->assertDontSee('recaptcha', false)
        ->assertDontSee('emailjs', false)
        ->assertDontSee('google.com', false);
})->with(['/', '/kontakt']);

it('covers every processing and right in the privacy policy', function () {
    $this->get('/datenschutz')
        ->assertDontSee('EmailJS')
        ->assertDontSee('reCAPTCHA')
        ->assertDontSee('gBridge')
        ->assertSee('Cloudflare, Inc.')
        ->assertSee('__cf_bm')
        ->assertSee('Plus Five Five, Inc.')
        ->assertSee('§ 25 Abs. 2 Nr. 2 TDDDG')
        ->assertSee('Widerspruchsrecht (Art. 21 DSGVO)')
        ->assertSee('Art. 77 DSGVO')
        ->assertSee('nach 7 Tagen gelöscht');
});

it('keeps the Impressum free of outdated or unnecessary details', function () {
    $this->get('/impressum')
        ->assertDontSee('ec.europa.eu/consumers/odr', false)
        ->assertDontSee('St.-Nr.')
        ->assertDontSee('Rechtssicher')
        ->assertSee('§ 36 VSBG')
        ->assertSee('§ 14 BGB');
});

it('links no pages that do not exist', function () {
    $this->get('/faq')->assertDontSee('/kostenrechner', false);
    $this->get('/')->assertDontSee('/leistungen', false);
});

// Every internal link leads to a page that answers, and every "#anchor" to an element with that id.
it('has no broken internal links or anchors', function (string $uri) {
    preg_match_all('#href="(/[^"]*|\#[^"]+)"#', $this->get($uri)->getContent(), $links);
    $pages = [];

    foreach (array_unique($links[1]) as $link) {
        [$path, $anchor] = array_pad(explode('#', $link, 2), 2, null);
        $path = parse_url($path === '' ? $uri : $path, PHP_URL_PATH);

        if (preg_match('#\.[a-z0-9]+$#', $path)) {
            expect(public_path($path))->toBeFile();

            continue;
        }

        $pages[$path] ??= $this->get($path)->assertOk()->getContent();

        if ($anchor !== null) {
            expect($pages[$path])->toContain('id="'.$anchor.'"');
        }
    }
})->with([
    '/', '/website-erstellen-lassen', '/website-pflege', '/preise', '/ueber-mich', '/faq', '/kontakt', '/impressum',
    '/datenschutz', '/webdesign-krefeld', '/ratgeber/was-kostet-eine-website',
]);

// The wider offer is gone; whoever follows an old link or search result lands on the website pages.
it('sends the pages of the former offer to the website pages for good', function (string $from, string $to) {
    $this->get($from)->assertStatus(301)->assertRedirect($to);
})->with([
    ['/leistungen', '/website-erstellen-lassen'],
    ['/erp-software', '/website-erstellen-lassen'],
    ['/crm-software', '/website-erstellen-lassen'],
    ['/app-entwickeln-lassen', '/website-erstellen-lassen'],
    ['/technologien', '/website-erstellen-lassen#technik'],
    ['/ratgeber', '/ratgeber/was-kostet-eine-website'],
    ['/ratgeber/individualsoftware-oder-standardsoftware', '/ratgeber/was-kostet-eine-website'],
]);

it('falls back to the default description', function () {
    $description = 'Websites für Handwerk, Handel und Mittelstand zum Festpreis ab '.Pricing::euro(1500).' netto. Mit Laravel entwickelt, 100 % remote aus Krefeld.';

    $this->get('/')
        ->assertSee('<meta name="description" content="'.$description.'">', false)
        ->assertSee('<meta property="og:description" content="'.$description.'">', false);
});

it('uses page specific descriptions and titles for search results and link previews', function () {
    $this->get('/faq')
        ->assertSee('<meta name="description" content="Was kostet eine Website, wie wird bezahlt, wie lange dauert es und wem gehört der Code? Antworten zu Paketen, Ablauf, Technik und Pflege.">', false)
        ->assertSee('<meta property="og:title" content="Fragen zu Website-Kosten und Ablauf | VelWebSolutions">', false);
});

it('keeps legal pages out of the search index', function (string $uri) {
    $this->get($uri)->assertSee('<meta name="robots" content="noindex, follow">', false);
})->with(['/impressum', '/datenschutz']);

it('does not mark regular pages as noindex', function () {
    $this->get('/')->assertDontSee('noindex', false);
});

it('marks the active main navigation link', function () {
    expect($this->get('/preise')->getContent())->toMatch('#href="/preise"\s+aria-current="page"#');
    $this->get('/')->assertDontSee('aria-current="page"', false);
});

it('links every page from the header, the mobile menu and the footer', function () {
    $html = $this->get('/')->getContent();
    preg_match('#<nav[^>]*aria-label="Hauptnavigation".*?</nav>#s', $html, $desktop);
    preg_match('#<nav aria-label="Mobile Navigation".*?</nav>#s', $html, $mobile);
    preg_match('#<footer.*?</footer>#s', $html, $footer);

    $navigationPaths = ['/website-erstellen-lassen', '/preise', '/website-pflege', '/ratgeber/was-kostet-eine-website', '/ueber-mich', '/faq'];

    foreach ($navigationPaths as $path) {
        expect($desktop[0])->toContain('href="'.$path.'"')
            ->and($mobile[0])->toContain('href="'.$path.'"')
            ->and($footer[0])->toContain('href="'.$path.'"');
    }

    expect($mobile[0])->toContain('href="/kontakt"')
        ->and($footer[0])->toContain('href="/webdesign-krefeld"')->toContain('href="/kontakt"')->toContain('href="/impressum"')->toContain('href="/datenschutz"')
        ->and($html)->toContain('popovertarget="mobile-menu"')->toContain('id="mobile-menu" popover');
});

it('names the current page in exactly one breadcrumb', function (string $uri, string $crumb) {
    $html = $this->get($uri)->getContent();

    expect(substr_count($html, 'aria-label="Breadcrumb"'))->toBe(1)
        ->and($html)->toMatch('#<li aria-current="page"[^>]*>'.preg_quote($crumb, '#').'</li>#');
})->with([
    ['/website-erstellen-lassen', 'Website erstellen lassen'],
    ['/website-pflege', 'Website-Pflege'],
    ['/preise', 'Preise'],
    ['/ueber-mich', 'Über mich'],
    ['/faq', 'FAQ'],
    ['/kontakt', 'Kontakt'],
    ['/impressum', 'Impressum'],
    ['/datenschutz', 'Datenschutz'],
    ['/webdesign-krefeld', 'Webdesign Krefeld'],
    ['/ratgeber/was-kostet-eine-website', 'Website-Kosten'],
]);

it('shows Mildcrowd as the own project, with the way into its test', function (string $uri) {
    $this->get($uri)
        ->assertSee('href="'.config('company.mildcrowd.join').'"', false)
        ->assertSee('src="/mildcrowd-pc-1280.webp"', false)
        ->assertSee('Echte Screenshots aus Mildcrowd')
        ->assertSee('sind Beispiele.');
})->with(['/', '/ueber-mich']);

it('shows the screenshots at the top of the start page, once, and leads from there to what Mildcrowd is', function () {
    $html = $this->get('/')->getContent();

    expect(substr_count($html, 'src="/mildcrowd-pc-1280.webp"'))->toBe(1)
        ->and(strpos($html, 'src="/mildcrowd-pc-1280.webp"'))->toBeLessThan(strpos($html, 'id="preise"'))
        ->and($html)->toContain('href="#mildcrowd"')->toContain('id="mildcrowd"');
});

it('renders every answer as a native exclusive accordion', function () {
    $html = $this->get('/faq')->getContent();
    $answers = substr_count($html, '<details name="faq"');

    expect($answers)->toBeGreaterThanOrEqual(12)
        ->and(substr_count($html, '<details'))->toBe($answers);
});

it('links the sections the privacy policy refers to', function () {
    $html = $this->get('/datenschutz')->getContent();

    foreach (['abschnitt-04', 'abschnitt-03-4'] as $anchor) {
        expect($html)->toContain('href="#'.$anchor.'"')->toContain('id="'.$anchor.'"');
    }
});

it('references only image and icon files that exist', function (string $uri) {
    $html = $this->get($uri)->getContent();
    preg_match_all('#(?:src|href|srcset|content)="([^"]+)"#', $html, $attributes);

    $files = collect($attributes[1])
        ->flatMap(fn (string $value) => preg_split('#,\s*#', $value))
        ->map(fn (string $value) => parse_url(explode(' ', $value)[0], PHP_URL_PATH))
        ->filter(fn (?string $path) => $path && preg_match('#\.(svg|png|ico|jpe?g|webp|avif|webmanifest)$#', $path))
        ->unique();

    expect($files)->not->toBeEmpty();
    $files->each(fn (string $path) => expect(public_path($path))->toBeFile());
})->with(['/', '/ueber-mich', '/preise', '/website-erstellen-lassen']);

it('lists only existing, indexable pages in the sitemap', function () {
    preg_match_all('#<loc>https://velwebsolutions\.de([^<]*)</loc>#', file_get_contents(public_path('sitemap.xml')), $locations);

    expect($locations[1])->toContain('/preise')->toContain('/website-pflege')->not->toContain('/leistungen')->not->toContain('/technologien');

    foreach ($locations[1] as $path) {
        $this->get($path)->assertOk()->assertDontSee('noindex', false);
    }
});

it('redirects unknown urls to the home page', function () {
    $this->get('/gibt-es-nicht')
        ->assertNotFound()
        ->assertSee('window.location.href = "/";', false);
});

it('renders every configured icon as inline svg', function () {
    foreach (array_keys(config('icons')) as $name) {
        $html = Blade::render('<x-icon :name="$name" class="w-4" />', ['name' => $name]);

        expect($html)
            ->toContain('<svg class="lucide lucide-'.$name.' w-4"')
            ->toContain(config("icons.{$name}"));
    }
});

// Prices, durations and steps appear on several pages; they all read config/company.php, so they cannot drift apart.
it('shows the same prices, durations and steps in the FAQ and on the prices page', function (string $uri) {
    $response = $this->get($uri);

    foreach (config('company.packages') as $package) {
        $response->assertSee($package['name'])
            ->assertSee(Pricing::euro($package['price']), false)
            ->assertSee(Pricing::euro(Pricing::gross($package['price'])), false)
            ->assertSee($package['duration']);
    }

    foreach (config('company.steps') as $step) {
        $response->assertSee($step['title']);
    }
})->with(['/faq', '/preise']);

it('takes the repeated facts from one place', function () {
    config([
        'company.hourly_rate' => 141,
        'company.response_time' => 'binnen einer Testfrist',
        'company.hosting' => 'Beispielsatz zum Hosting.',
    ]);

    foreach (['/', '/website-erstellen-lassen', '/website-pflege', '/preise', '/ueber-mich', '/faq', '/kontakt'] as $uri) {
        $this->get($uri)
            ->assertDontSee('zwei Werktagen')
            ->assertDontSee('125 €', false)
            ->assertDontSee("125\u{00A0}€", false)
            ->assertSee('binnen einer Testfrist');
    }

    $this->get('/preise')->assertSee("141\u{00A0}€", false)->assertSee('Beispielsatz zum Hosting.');
    $this->get('/faq')->assertSee("141\u{00A0}€", false)->assertSee('Beispielsatz zum Hosting.');
});

it('asks for payment in three parts, never for all of it in advance', function (string $uri) {
    $this->get($uri)
        ->assertSee('drei Abschlägen')
        ->assertDontSee('Vorkasse');
})->with([
    '/', '/website-erstellen-lassen', '/website-pflege', '/preise', '/webdesign-krefeld', '/ueber-mich', '/faq', '/kontakt',
    '/ratgeber/was-kostet-eine-website',
]);

// 30, 40 and 30 percent are worked out for every package wherever the packages are shown or explained.
it('works out the instalments of every package', function (string $uri) {
    $response = $this->get($uri);

    foreach (config('company.packages') as $package) {
        foreach (Pricing::instalments($package['price']) as $part) {
            $response->assertSee(Pricing::euro($part['amount']), false);
        }
    }

    $response->assertSee("30\u{00A0}%", false);
})->with(['/', '/website-erstellen-lassen', '/preise', '/webdesign-krefeld', '/faq', '/ratgeber/was-kostet-eine-website']);

it('works out the instalments net and gross in the table of the prices page', function () {
    preg_match('#<table[^>]*price-table-split.*?</table>#s', $this->get('/preise')->getContent(), $table);

    expect($table[0])
        ->toContain("900\u{00A0}€")->toContain("1.071\u{00A0}€ brutto")
        ->toContain("1.200\u{00A0}€")->toContain("1.428\u{00A0}€ brutto")
        ->toContain("450\u{00A0}€")->toContain("535,50\u{00A0}€ brutto")
        ->toContain("2.000\u{00A0}€")->toContain("2.380\u{00A0}€ brutto");
});

it('names the business with its owner in footer, imprint, privacy policy and address', function (string $uri) {
    $this->get($uri)->assertSee('Tobias Kubina - VelWebSolutions');
})->with(['/', '/impressum', '/datenschutz', '/kontakt']);

it('explains how the durations are calculated wherever they are listed', function (string $uri) {
    $this->get($uri)->assertSee("bis zu 32\u{00A0}Stunden", false);
})->with(['/', '/preise', '/faq', '/website-erstellen-lassen', '/webdesign-krefeld', '/ratgeber/was-kostet-eine-website']);

// Every package button names its package in the address, and the contact form knows each of these names.
it('hands the chosen package to the contact form', function () {
    preg_match_all('#href="/kontakt\?paket=([a-z]+)"#', $this->get('/preise')->getContent(), $links);

    $keys = array_column(config('company.packages'), 'key');

    expect(array_values(array_unique($links[1])))->toEqualCanonicalizing($keys);

    $contact = $this->get('/kontakt')->getContent();

    foreach ([...$keys, 'individuell'] as $key) {
        expect($contact)->toContain($key);
    }
});

it('says what the monthly care includes, what it does not, and what it costs', function () {
    $response = $this->get('/website-pflege')
        ->assertSee(Pricing::euro(config('company.care.price')), false)
        ->assertSee(Pricing::euro(Pricing::gross(config('company.care.price'))), false)
        ->assertSee(config('company.care.terms'));

    foreach ([...config('company.care.points'), ...config('company.care.excluded')] as $point) {
        $response->assertSee($point);
    }
});

it('promises no reaction time that the monthly project hours cannot keep', function (string $uri) {
    $this->get($uri)
        ->assertDontSee('24 Stunden')
        ->assertDontSee('umgehend')
        ->assertDontSee('startet, sobald');
})->with('pages');

it('says how fast an answer comes and how existing clients reach the phone', function () {
    $this->get('/kontakt')
        ->assertSee(config('company.response_time'))
        ->assertSee(config('company.phone_terms'));

    $this->get('/webdesign-krefeld')->assertSee(config('company.phone_terms'));
    $this->get('/website-pflege')->assertSee(config('company.critical_bugs'));
    $this->get('/faq')->assertSee(config('company.critical_bugs'));
    $this->get('/ueber-mich')->assertSee('bis zu '.config('company.project_hours_per_month'));
});
