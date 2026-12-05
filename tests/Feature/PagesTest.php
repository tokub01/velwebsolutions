<?php

use Illuminate\Support\Facades\Blade;

/*
 * Smoke tests for the static pages: every route renders inside the shared layout with its own
 * <title>, and the SEO meta (description, robots) matches what the former Nuxt site sent.
 */

dataset('pages', [
    'home' => ['/', 'VelWebSolutions | Digitale Lösungen für den Mittelstand', 'Chaos-Systemen.'],
    'leistungen' => ['/leistungen', 'Software Engineering &amp; ERP Systeme | Tobias Kubina', 'Mission Control'],
    'ueber-mich' => ['/ueber-mich', 'Über mich | Tobias Kubina', 'Track <br /><span class="text-[#FF2D20]">Record.</span>'],
    'technologien' => ['/technologien', 'Tech-Stack &amp; Engineering | VelWebSolutions', 'GitHub Actions'],
    'faq' => ['/faq', 'FAQ - Häufig gestellte Fragen | VelWebSolutions', 'Gehört die Website nach dem Launch mir?'],
    'kontakt' => ['/kontakt', 'Schnittstelle: Kontakt | VelWebSolutions', 'Projekt <br/><span class="text-red-600">Briefing.</span>'],
    'impressum' => ['/impressum', 'Impressum | VelWebSolutions', 'DE459259380'],
    'datenschutz' => ['/datenschutz', 'Datenschutz &amp; Compliance | VelWebSolutions', 'Drittanbieter & Hosting'],
]);

it('renders the page inside the shared layout', function (string $uri, string $title, string $content) {
    $this->get($uri)
        ->assertOk()
        ->assertSee("<title>{$title}</title>", false)
        ->assertSee($content, false)
        ->assertSee('Cookie_Einstellungen')
        ->assertSee('Privacy_Control_Panel');
})->with('pages');

// The privacy policy only covers the consent cookie, so pages must not set session or CSRF cookies.
it('does not set any cookies', function (string $uri) {
    expect($this->get($uri)->headers->getCookies())->toBeEmpty();
})->with(['/', '/kontakt', '/datenschutz']);

// Pages are the same for every visitor, so the Laravel Cloud edge (Cloudflare) may serve them from its cache
// instead of waking the hibernating app for every crawler hit.
it('lets the edge cache the pages', function (string $uri) {
    $cacheControl = $this->get($uri)->headers->get('Cache-Control');

    expect($cacheControl)
        ->toContain('public')
        ->toContain('s-maxage=3600')
        ->toContain('max-age=300');
})->with(['/', '/leistungen', '/kontakt', '/datenschutz']);

it('names the current hosting in the privacy policy', function () {
    $this->get('/datenschutz')
        ->assertSee('Hosting (Laravel Cloud)')
        ->assertSee('Laravel Holdings Inc.')
        ->assertSee('Frankfurt am Main')
        ->assertDontSee('IONOS')
        ->assertDontSee('Nuxt')
        ->assertDontSee('GA4');
});

it('does not promise tracking in the cookie banner', function () {
    $this->get('/')
        ->assertSee('Aktiviert reCAPTCHA & EmailJS', false)
        ->assertDontSee('Tracking');
});

it('covers every processing and right in the privacy policy', function () {
    $this->get('/datenschutz')
        ->assertSee('EmailJS Pte. Ltd.')
        ->assertDontSee('gBridge')
        ->assertSee('Cloudflare, Inc.')
        ->assertSee('__cf_bm')
        ->assertSee('Google LLC')
        ->assertSee('§ 25 Abs. 1 TDDDG')
        ->assertSee('Widerspruchsrecht (Art. 21 DSGVO)')
        ->assertSee('Art. 77 DSGVO')
        ->assertSee('nach 7 Tagen gelöscht');
});

// Refusing must be as easy as accepting (same level, same weight), and the banner links the legal pages.
it('offers refusing next to accepting in the cookie banner', function () {
    $this->get('/')
        ->assertSee('Alle akzeptieren')
        ->assertSee('@click="declineAll"', false)
        ->assertSee('Nur notwendige')
        // A click next to the banner must not count as a choice.
        ->assertSee('backdrop-blur-xs pointer-events-auto"></div>', false);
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
    $this->get('/faq')->assertDontSee('/preise', false)->assertDontSee('/kostenrechner', false);
    $this->get('/')->assertDontSee('/leistungen/', false);
});

it('falls back to the default description', function () {
    $this->get('/')->assertSee('<meta name="description" content="Ihre Webentwicklung Agentur.">', false);
});

it('uses page specific descriptions', function () {
    $this->get('/faq')->assertSee('Antworten auf Fragen zu Preisen, Laravel, Vue.js und Projektablauf.', false);
    $this->get('/technologien')->assertSee('<meta property="og:title" content="Tech-Stack &amp; Engineering | VelWebSolutions">', false);
});

it('keeps legal pages out of the search index', function (string $uri) {
    $this->get($uri)->assertSee('<meta name="robots" content="noindex, follow">', false);
})->with(['/impressum', '/datenschutz']);

it('does not mark regular pages as noindex', function () {
    $this->get('/')->assertDontSee('name="robots"', false);
});

it('marks the active main navigation link', function () {
    $this->get('/leistungen')->assertSee('text-red-600 is-active', false);
    $this->get('/')->assertDontSee('is-active"', false);
});

it('redirects unknown urls to the home page', function () {
    $this->get('/gibt-es-nicht')
        ->assertNotFound()
        ->assertSee('window.location.href = "/";', false);
});

it('passes the public mail and captcha keys to the contact form', function () {
    config([
        'services.emailjs.service_id' => 'service_test',
        'services.emailjs.template_id' => 'template_test',
        'services.emailjs.public_key' => 'public_test',
        'services.recaptcha.site_key' => 'site_test',
    ]);

    $this->get('/kontakt')
        ->assertSee('service_test')
        ->assertSee('template_test')
        ->assertSee('public_test')
        ->assertSee('site_test');
});

it('renders every configured icon as inline svg', function () {
    foreach (array_keys(config('icons')) as $name) {
        $html = Blade::render('<x-icon :name="$name" class="w-4" />', ['name' => $name]);

        expect($html)
            ->toContain('<svg class="lucide lucide-'.$name.' w-4"')
            ->toContain(config("icons.{$name}"));
    }
});
