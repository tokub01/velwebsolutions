<?php

use App\Pricing;
use Illuminate\Support\Facades\Blade;

/*
 * Smoke tests for the static pages: every route renders inside the shared layout with its own
 * <title>, and the SEO meta (description, robots) is right. What search engines read beyond that is in SeoTest.
 */

dataset('pages', [
    'home' => ['/', 'Websites und Software entwickeln lassen | VelWebSolutions', 'Websites und Software für Handwerk und Mittelstand'],
    'leistungen' => ['/leistungen', 'Softwareentwicklung, Websites und Apps | VelWebSolutions', 'ERP-Software nach Maß'],
    'preise' => ['/preise', 'Preise für Software, Websites und Apps | VelWebSolutions', 'Shop, Portal oder Webanwendung'],
    'ueber-mich' => ['/ueber-mich', 'Tobias Kubina, Laravel-Entwickler | VelWebSolutions', 'Geschäftskritische Systeme'],
    'faq' => ['/faq', 'Fragen zu Website- und Softwarekosten | VelWebSolutions', 'Gehört die Website nach dem Launch mir?'],
    'kontakt' => ['/kontakt', 'Kostenloses Erstgespräch anfragen | VelWebSolutions', 'Ihre Anfrage'],
    'impressum' => ['/impressum', 'Impressum | VelWebSolutions', 'DE459259380'],
    'datenschutz' => ['/datenschutz', 'Datenschutz &amp; Compliance | VelWebSolutions', 'Drittanbieter & Hosting'],
    'erp' => ['/erp-software', 'ERP-Software für Handwerk und kleine Unternehmen | VelWebSolutions', 'Was Ihr ERP-System übernehmen kann'],
    'crm' => ['/crm-software', 'CRM-Software für Handwerker und Mittelstand | VelWebSolutions', 'Wenn Anfragen liegen bleiben'],
    'websites' => ['/website-erstellen-lassen', 'Website erstellen lassen: Preise und Dauer | VelWebSolutions', 'Preise und Dauer'],
    'app' => ['/app-entwickeln-lassen', 'App entwickeln lassen für iOS und Android | VelWebSolutions', 'Was Ihre App übernehmen kann'],
    'krefeld' => ['/webdesign-krefeld', 'Webdesign und Softwareentwicklung in Krefeld | VelWebSolutions', 'Ihr Entwickler aus Krefeld statt Agentur'],
    'ratgeber' => ['/ratgeber', 'Ratgeber zu Websites und Software | VelWebSolutions', 'Individualsoftware oder Standardsoftware?'],
    'website-kosten' => ['/ratgeber/was-kostet-eine-website', 'Was kostet eine Website 2027? | VelWebSolutions', 'So vergleichen Sie Website-Angebote'],
    'individualsoftware' => ['/ratgeber/individualsoftware-oder-standardsoftware', 'Individualsoftware vs. Standardsoftware | VelWebSolutions', 'Wann sich Individualsoftware lohnt'],
]);

it('renders the page inside the shared layout', function (string $uri, string $title, string $content) {
    $this->get($uri)
        ->assertOk()
        ->assertSee("<title>{$title}</title>", false)
        ->assertSee($content, false)
        ->assertDontSee('Cookie_Einstellungen');
})->with('pages');

// The site sets no cookies of its own (privacy policy, section 04), so it needs no cookie banner.
it('does not set any cookies', function (string $uri) {
    expect($this->get($uri)->headers->getCookies())->toBeEmpty();
})->with(['/', '/kontakt', '/datenschutz', '/erp-software', '/ratgeber/was-kostet-eine-website']);

// Pages are the same for every visitor, so the Laravel Cloud edge (Cloudflare) may serve them from its cache
// instead of waking the hibernating app for every crawler hit.
it('lets the edge cache the pages', function (string $uri) {
    $cacheControl = $this->get($uri)->headers->get('Cache-Control');

    expect($cacheControl)
        ->toContain('public')
        ->toContain('s-maxage=3600')
        ->toContain('max-age=300');
})->with(['/', '/leistungen', '/preise', '/datenschutz', '/erp-software', '/crm-software', '/website-erstellen-lassen', '/app-entwickeln-lassen', '/webdesign-krefeld', '/ratgeber/was-kostet-eine-website']);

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
    $this->get('/')->assertDontSee('/leistungen/', false);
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
    '/', '/leistungen', '/preise', '/ueber-mich', '/faq', '/kontakt', '/impressum', '/datenschutz', '/erp-software',
    '/crm-software', '/website-erstellen-lassen', '/app-entwickeln-lassen', '/webdesign-krefeld', '/ratgeber', '/ratgeber/was-kostet-eine-website',
    '/ratgeber/individualsoftware-oder-standardsoftware',
]);

it('falls back to the default description', function () {
    $description = 'Websites, Shops und Webanwendungen für Handwerk, Handel und Mittelstand, dazu ERP, CRM und Apps. 100 % remote aus Krefeld, '.Pricing::euro(125).' netto pro Stunde.';

    $this->get('/')
        ->assertSee('<meta name="description" content="'.$description.'">', false)
        ->assertSee('<meta property="og:description" content="'.$description.'">', false);
});

it('uses page specific descriptions and titles for search results and link previews', function () {
    $this->get('/faq')
        ->assertSee('<meta name="description" content="Was kostet eine Website oder Software, wie lange dauert ein Projekt, wem gehört der Code? Antworten zu Preisen, Ablauf, Technik und Support.">', false)
        ->assertSee('<meta property="og:title" content="Fragen zu Website- und Softwarekosten | VelWebSolutions">', false);
});

it('keeps legal pages out of the search index', function (string $uri) {
    $this->get($uri)->assertSee('<meta name="robots" content="noindex, follow">', false);
})->with(['/impressum', '/datenschutz']);

it('does not mark regular pages as noindex', function () {
    $this->get('/')->assertDontSee('noindex', false);
});

it('marks the active main navigation link', function () {
    expect($this->get('/leistungen')->getContent())->toMatch('#href="/leistungen"\s+aria-current="page"#');
    $this->get('/')->assertDontSee('aria-current="page"', false);
});

it('links every page from the header, the mobile menu and the footer', function () {
    $html = $this->get('/')->getContent();
    preg_match('#<nav[^>]*aria-label="Hauptnavigation".*?</nav>#s', $html, $desktop);
    preg_match('#<nav aria-label="Leistungen".*?</nav>#s', $html, $solutions);
    preg_match('#<nav aria-label="Mobile Navigation".*?</nav>#s', $html, $mobile);
    preg_match('#<footer.*?</footer>#s', $html, $footer);

    $solutionPaths = ['/erp-software', '/crm-software', '/website-erstellen-lassen', '/app-entwickeln-lassen', '/webdesign-krefeld', '/leistungen'];
    $navigationPaths = ['/preise', '/ratgeber', '/ueber-mich', '/faq'];

    foreach ($solutionPaths as $path) {
        expect($solutions[0])->toContain('href="'.$path.'"')
            ->and($mobile[0])->toContain('href="'.$path.'"')
            ->and($footer[0])->toContain('href="'.$path.'"');
    }

    foreach ($navigationPaths as $path) {
        expect($desktop[0])->toContain('href="'.$path.'"')->and($mobile[0])->toContain('href="'.$path.'"');
    }

    expect($desktop[0])->toContain('popovertarget="solutions-menu"')
        ->and($footer[0])->toContain('href="/kontakt"')->toContain('href="/impressum"')->toContain('href="/datenschutz"')
        ->and($html)->toContain('id="solutions-menu" popover')
        ->toContain('popovertarget="mobile-menu"')->toContain('id="mobile-menu" popover');
});

it('names the current page in exactly one breadcrumb', function (string $uri, string $crumb) {
    $html = $this->get($uri)->getContent();

    expect(substr_count($html, 'aria-label="Breadcrumb"'))->toBe(1)
        ->and($html)->toMatch('#<li aria-current="page"[^>]*>'.preg_quote($crumb, '#').'</li>#');
})->with([
    ['/leistungen', 'Leistungen'],
    ['/ueber-mich', 'Über mich'],
    ['/preise', 'Preise'],
    ['/faq', 'FAQ'],
    ['/kontakt', 'Kontakt'],
    ['/impressum', 'Impressum'],
    ['/datenschutz', 'Datenschutz'],
    ['/erp-software', 'ERP-Software'],
    ['/crm-software', 'CRM-Software'],
    ['/website-erstellen-lassen', 'Website erstellen lassen'],
    ['/app-entwickeln-lassen', 'App entwickeln lassen'],
    ['/webdesign-krefeld', 'Webdesign Krefeld'],
    ['/ratgeber', 'Ratgeber'],
    ['/ratgeber/was-kostet-eine-website', 'Website-Kosten'],
    ['/ratgeber/individualsoftware-oder-standardsoftware', 'Individualsoftware'],
]);

it('shows Mildcrowd as the own project, with the way into its test', function (string $uri) {
    $this->get($uri)
        ->assertSee('href="'.config('company.mildcrowd.join').'"', false)
        ->assertSee('src="/mildcrowd-pc-1280.webp"', false)
        ->assertSee('Echte Screenshots aus Mildcrowd')
        ->assertSee('sind Beispiele.');
})->with(['/', '/ueber-mich', '/app-entwickeln-lassen']);

it('shows the screenshots at the top of the start page, once, and leads from there to what Mildcrowd is', function () {
    $html = $this->get('/')->getContent();

    expect(substr_count($html, 'src="/mildcrowd-pc-1280.webp"'))->toBe(1)
        ->and(strpos($html, 'src="/mildcrowd-pc-1280.webp"'))->toBeLessThan(strpos($html, 'id="preise"'))
        ->and($html)->toContain('href="#mildcrowd"')->toContain('id="mildcrowd"');
});

// The packages are website packages, so the app page must not match an app budget with one of them.
it('calculates an app budget without naming a website package', function () {
    $this->get('/app-entwickeln-lassen')
        ->assertSee('id="rechner"', false)
        ->assertDontSee('Das entspricht dem Paket');
    $this->get('/preise')->assertSee('Das entspricht dem Paket');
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
})->with(['/', '/ueber-mich', '/preise', '/app-entwickeln-lassen']);

it('lists only existing, indexable pages in the sitemap', function () {
    preg_match_all('#<loc>https://velwebsolutions\.de([^<]*)</loc>#', file_get_contents(public_path('sitemap.xml')), $locations);

    expect($locations[1])->toContain('/preise')->not->toContain('/ablauf')->not->toContain('/technologien');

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

it('sends the former technology page to the section on the services page', function () {
    $this->get('/technologien')->assertStatus(301)->assertRedirect('/leistungen#technik');
    $this->get('/leistungen')->assertSee('id="technik"', false);
});

// Prices, durations and steps appear on several pages; they all read config/company.php, so they cannot drift apart.
it('shows the same prices, durations and steps in the FAQ and on the prices page', function (string $uri) {
    $response = $this->get($uri);
    $vat = 100 + config('company.vat_percent');

    foreach (config('company.packages') as $package) {
        $response->assertSee($package['name'])
            ->assertSee(number_format($package['price'], 0, ',', '.')."\u{00A0}€", false)
            ->assertSee(number_format($package['price'] * $vat / 100, 0, ',', '.')."\u{00A0}€", false)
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

    foreach (['/', '/leistungen', '/preise', '/ueber-mich', '/faq', '/kontakt'] as $uri) {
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
})->with(['/', '/preise', '/faq', '/kontakt']);

it('names the business with its owner in footer, imprint, privacy policy and address', function (string $uri) {
    $this->get($uri)->assertSee('Tobias Kubina - VelWebSolutions');
})->with(['/', '/impressum', '/datenschutz', '/kontakt']);

it('explains how the durations are calculated wherever they are listed', function (string $uri) {
    $this->get($uri)->assertSee("bis zu 32\u{00A0}Stunden", false);
})->with(['/', '/preise', '/faq', '/website-erstellen-lassen', '/ratgeber/was-kostet-eine-website']);

it('leads with websites on the start page', function () {
    $html = $this->get('/')->getContent();

    expect(strpos($html, 'Die Website bringt keine Anfragen?'))->toBeLessThan(strpos($html, 'Mehr zu ERP-Software'));
});

it('shows how ERP, CRM and apps grow step by step', function (string $uri) {
    $this->get($uri)->assertSee('Schritt für Schritt statt Großprojekt');
})->with(['/erp-software', '/crm-software', '/app-entwickeln-lassen']);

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
    $this->get('/leistungen')->assertSee(config('company.critical_bugs'));
    $this->get('/faq')->assertSee(config('company.critical_bugs'));
    $this->get('/ueber-mich')->assertSee('bis zu '.config('company.project_hours_per_month'));
});
