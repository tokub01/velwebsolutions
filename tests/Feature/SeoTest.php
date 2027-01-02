<?php

use App\Seo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;

/*
 * What search engines need from the site: a sitemap that lists every indexable page, one canonical address per page,
 * distinct titles and descriptions, valid structured data, and the landing pages with their enquiry form.
 */

/** @return list<string> the paths of all pages that are meant to be found */
function indexablePages(): array
{
    return [
        '/', '/website-erstellen-lassen', '/website-pflege', '/preise', '/webdesign-krefeld', '/ueber-mich', '/faq',
        '/kontakt', '/ratgeber/was-kostet-eine-website',
    ];
}

/** @return list<array<string, mixed>> every schema.org node in the page's JSON-LD blocks */
function structuredData(string $html): array
{
    preg_match_all('#<script type="application/ld\+json">(.*?)</script>#s', $html, $blocks);

    return collect($blocks[1])
        ->map(fn (string $json) => json_decode($json, true, flags: JSON_THROW_ON_ERROR))
        ->each(fn (array $data) => expect($data['@context'] ?? null)->toBe('https://schema.org'))
        ->flatMap(fn (array $data) => $data['@graph'] ?? [$data])
        ->all();
}

function sitemap(): SimpleXMLElement
{
    $previous = libxml_use_internal_errors(true);
    $xml = simplexml_load_file(public_path('sitemap.xml'));
    libxml_use_internal_errors($previous);

    return $xml ?: throw new RuntimeException('sitemap.xml is not well-formed XML');
}

it('publishes a well-formed sitemap of absolute addresses on the canonical domain', function () {
    $xml = sitemap();

    expect($xml->getName())->toBe('urlset')
        ->and($xml->getNamespaces()[''] ?? null)->toBe('http://www.sitemaps.org/schemas/sitemap/0.9');

    $locations = [];

    foreach ($xml->url as $url) {
        $locations[] = (string) $url->loc;
        expect((string) $url->loc)->toStartWith(config('company.url').'/')
            ->and((string) $url->lastmod)->toMatch('/^\d{4}-\d{2}-\d{2}$/')
            ->and(strtotime((string) $url->lastmod))->toBeLessThanOrEqual(time() + 86400);
    }

    expect($locations)->toBe(array_values(array_unique($locations)));
});

it('lists every indexable page in the sitemap, and nothing else', function () {
    $listed = [];

    foreach (sitemap()->url as $url) {
        $listed[] = '/'.ltrim((string) parse_url((string) $url->loc, PHP_URL_PATH), '/');
    }

    $pages = collect(Route::getRoutes()->getRoutesByMethod()['GET'])
        ->filter(fn ($route) => in_array('web', $route->gatherMiddleware(), true) && ! str_contains($route->uri(), '{'))
        // Redirects of former pages are not pages of their own.
        ->reject(fn ($route) => str_contains($route->getActionName(), 'RedirectController'))
        ->map(fn ($route) => '/'.ltrim($route->uri(), '/'))
        ->reject(fn (string $path) => in_array($path, ['/kontakt/token', '/impressum', '/datenschutz', '/up'], true))
        ->values()
        ->all();

    expect($listed)->toEqualCanonicalizing($pages)->toEqualCanonicalizing(indexablePages());
});

it('tells crawlers where the sitemap is and blocks none of its pages', function () {
    $robots = file_get_contents(public_path('robots.txt'));

    expect($robots)->toContain('Sitemap: '.config('company.url').'/sitemap.xml');

    // The rules for every crawler and for Googlebot, as a crawler reads them: groups of user agents and rules.
    $rules = [];
    $agents = [];
    $inRules = false;

    foreach (preg_split('/\R/', $robots) as $line) {
        if (preg_match('/^\s*User-agent:\s*(\S+)/i', $line, $match)) {
            $agents = $inRules ? [] : $agents;
            $agents[] = strtolower($match[1]);
            $inRules = false;
        } elseif (preg_match('/^\s*(Allow|Disallow|Crawl-delay):\s*(\S*)/i', $line, $match)) {
            $inRules = true;

            if (strtolower($match[1]) === 'disallow' && array_intersect($agents, ['*', 'googlebot']) && $match[2] !== '') {
                $rules[] = $match[2];
            }
        }
    }

    expect($rules)->not->toBeEmpty();

    foreach (indexablePages() as $page) {
        foreach ($rules as $rule) {
            expect(str_starts_with($page, $rule))->toBeFalse("{$page} is blocked by Disallow: {$rule}");
        }
    }
});

it('gives every indexable page one canonical address on the canonical domain', function (string $uri) {
    $this->get($uri.'?utm=1')
        ->assertOk()
        ->assertSee('<link rel="canonical" href="'.config('company.url').$uri.'">', false)
        ->assertSee('<meta name="robots" content="max-image-preview:large">', false)
        ->assertDontSee('noindex', false);
})->with(fn () => indexablePages());

it('gives the spelling with a trailing slash the canonical address without it', function () {
    // The test client trims slashes off its requests, so this one is built by hand.
    app()->instance('request', Request::create('/preise/'));

    expect(Seo::currentUrl())->toBe(config('company.url').'/preise')
        ->and(Seo::shareImage()['url'])->toContain('/og-preise.png');
});

it('gives legal pages no canonical address', function (string $uri) {
    $this->get($uri)->assertDontSee('rel="canonical"', false);
})->with(['/impressum', '/datenschutz']);

it('has one headline and a distinct title and description on every page', function () {
    $titles = [];
    $descriptions = [];

    foreach (indexablePages() as $page) {
        $html = $this->get($page)->getContent();
        preg_match('#<title>(.*?)</title>#', $html, $title);
        preg_match('#<meta name="description" content="(.*?)">#', $html, $description);
        $description = html_entity_decode($description[1]);

        expect(substr_count($html, '<h1'))->toBe(1, $page)
            ->and(mb_strlen($description))->toBeGreaterThanOrEqual(50, $page)->toBeLessThanOrEqual(165, $page);

        $titles[$page] = $title[1];
        $descriptions[$page] = $description;
    }

    expect(array_unique($titles))->toHaveCount(count($titles))
        ->and(array_unique($descriptions))->toHaveCount(count($descriptions));
});

it('describes the business, the services and the guides in structured data', function (string $uri, array $types) {
    $nodes = structuredData($this->get($uri)->getContent());

    expect(array_column($nodes, '@type'))->toContain(...$types);
})->with([
    ['/', ['ProfessionalService', 'WebSite']],
    ['/website-erstellen-lassen', ['Service', 'ProfessionalService', 'BreadcrumbList']],
    ['/website-pflege', ['Service', 'BreadcrumbList']],
    ['/webdesign-krefeld', ['ProfessionalService', 'BreadcrumbList']],
    ['/ratgeber/was-kostet-eine-website', ['Article', 'BreadcrumbList']],
    ['/faq', ['FAQPage', 'BreadcrumbList']],
]);

it('never offers the phone number to search engines, which is for existing clients', function () {
    $json = json_encode(structuredData($this->get('/')->getContent()));

    expect($json)->not->toContain('telephone')->not->toContain(config('company.phone_link'));
});

it('puts an enquiry form with the packages to pick from on each landing page', function (string $uri) {
    $html = $this->get($uri)->getContent();

    expect($html)->toContain('id="anfrage"')->toContain('href="#anfrage"')
        // Cached pages carry no timestamp; the script fetches one when the visitor starts on the form.
        ->toContain('x-ref="startedAt" value=""');

    foreach (config('company.topics') as $topic) {
        expect($html)->toContain('value="Anfrage: '.$topic.'"');
    }
})->with(['/', '/website-erstellen-lassen', '/website-pflege', '/webdesign-krefeld', '/ratgeber/was-kostet-eine-website']);

it('preselects the care on its own page and nothing elsewhere', function () {
    expect($this->get('/website-pflege')->getContent())->toMatch('#value="Anfrage: Website-Pflege"[^>]*checked#')
        ->and($this->get('/website-erstellen-lassen')->getContent())->not->toMatch('#value="Anfrage: [^"]+"[^>]*checked#');
});

it('hands out a fresh timestamp that the form accepts after a moment', function () {
    Mail::fake();
    config(['mail.contact_address' => 'info@example.tld']);
    $this->freezeTime();

    $response = $this->getJson('/kontakt/token')->assertOk()->assertHeader('X-Robots-Tag', 'noindex');
    expect($response->headers->get('Cache-Control'))->toContain('no-store')
        ->and($response->headers->getCookies())->toBeEmpty();

    $token = $response->json('started_at');
    expect((int) Crypt::decryptString($token))->toBe(now()->timestamp);

    $message = ['title' => 'Anfrage: Firmenwebsite', 'name' => 'Erika Muster', 'email' => 'erika@example.tld', 'message' => 'Hallo', 'website' => '', 'started_at' => $token];

    $this->postJson('/kontakt', $message)->assertJsonValidationErrors('started_at');
    $this->travel(5)->seconds();
    $this->postJson('/kontakt', $message)->assertOk();

    Mail::assertSentCount(1);
});

it('gives every indexable page its own share picture with a text alternative', function () {
    $pictures = [];

    foreach (indexablePages() as $page) {
        $html = $this->get($page)->getContent();
        preg_match('#<meta property="og:image" content="https://velwebsolutions\.de/([a-z-]+\.png)\?v=\d+">#', $html, $image);

        expect($image)->not->toBeEmpty("{$page} has no share picture");
        expect(public_path($image[1]))->toBeFile();
        expect(array_slice(getimagesize(public_path($image[1])), 0, 2))->toBe([1200, 630]);
        expect($html)->toContain('<meta property="og:image:alt" content="VelWebSolutions: ');

        $pictures[$page] = $image[1];
    }

    expect(array_unique($pictures))->toBe($pictures);
});

// Some share pictures show prices as pixels, so they have to be rendered again when a price changes.
it('keeps the prices that the share pictures show', function () {
    expect(array_column(config('company.packages'), 'price'))->toBe([1500, 3000, 5000])
        ->and(config('company.care.price'))->toBe(79);
});

it('marks the guides as articles', function () {
    $this->get('/ratgeber/was-kostet-eine-website')->assertSee('<meta property="og:type" content="article">', false);
    $this->get('/preise')->assertSee('<meta property="og:type" content="website">', false);
});
