<?php

namespace App;

/**
 * The structured data (schema.org) that search engines read: who runs the site, where a page sits in it and what it
 * offers. The facts come from config/company.php, so they cannot contradict the text of the pages.
 */
class Seo
{
    /**
     * The picture that link previews show, one per indexable page: file in public/ and what it stands for, as its
     * text alternative. Pages without their own use the one of the start page. Chat apps such as WhatsApp show only
     * the middle square, very small, so that square holds just the mark or portrait and a short label.
     */
    private const SHARE_IMAGES = [
        '/' => ['og-image', 'Software nach Maß für Handwerk und Mittelstand. ERP, CRM, Websites und Apps.'],
        '/erp-software' => ['og-erp', 'ERP-Software nach Maß. Angebote, Aufträge und Rechnungen in einem System.'],
        '/crm-software' => ['og-crm', 'CRM-Software nach Maß. Anfragen, Angebote und Zahlungen an einem Ort.'],
        '/website-erstellen-lassen' => ['og-website', 'Website erstellen lassen. Nach Maß, ohne WordPress.'],
        '/app-entwickeln-lassen' => ['og-app', 'App entwickeln lassen für iOS und Android. Native Apps, Backend mit Laravel.'],
        '/webdesign-krefeld' => ['og-krefeld', 'Webdesign und Softwareentwicklung in Krefeld. Direkt mit dem Entwickler.'],
        '/leistungen' => ['og-leistungen', 'Softwareentwicklung, Websites und Apps. Alles aus einer Hand.'],
        '/preise' => ['og-preise', 'Preise für Software, Websites und Apps. Pakete und Stundenkontingente.'],
        '/ueber-mich' => ['og-ueber-mich', 'Tobias Kubina, Laravel-Entwickler aus Krefeld.'],
        '/faq' => ['og-faq', 'Häufige Fragen zu Website und Software: Preise, Ablauf, Technik und Support.'],
        '/kontakt' => ['og-kontakt', 'Kostenloses Erstgespräch. Erzählen Sie mir, wo es hakt.'],
        '/ratgeber' => ['og-ratgeber', 'Ratgeber zu Websites und Software.'],
        '/ratgeber/was-kostet-eine-website' => ['og-website-kosten', 'Was kostet eine Website 2027?'],
        '/ratgeber/individualsoftware-oder-standardsoftware' => ['og-individualsoftware', 'Individualsoftware oder Standardsoftware? Unterschiede und Kosten.'],
    ];

    /** Counted up when the pictures change, so that platforms which cached an older one fetch it again. */
    private const SHARE_VERSION = 5;

    /**
     * @return array{url: string, alt: string}
     */
    public static function shareImage(?string $path = null): array
    {
        [$file, $text] = self::SHARE_IMAGES[$path ?? request()->getPathInfo()] ?? self::SHARE_IMAGES['/'];

        return [
            'url' => self::url($file.'.png?v='.self::SHARE_VERSION),
            'alt' => 'VelWebSolutions: '.$text,
        ];
    }

    /** The address of a path on the one domain that search engines should index. */
    public static function url(string $path = '/'): string
    {
        return config('company.url').'/'.ltrim($path, '/');
    }

    /** The address of the current page, without its query string. */
    public static function currentUrl(): string
    {
        return self::url(request()->getPathInfo());
    }

    public static function businessId(): string
    {
        return self::url().'#betrieb';
    }

    /**
     * The business behind the site. The phone number is left out on purpose: it is for existing clients only, and a
     * search engine would offer it as a call button to everyone.
     *
     * @return array<string, mixed>
     */
    public static function business(): array
    {
        $company = config('company');

        return [
            '@type' => 'ProfessionalService',
            '@id' => self::businessId(),
            'name' => $company['name'],
            'legalName' => $company['legal_name'],
            'url' => self::url(),
            'image' => self::shareImage('/')['url'],
            'logo' => self::url('apple-touch-icon.png'),
            'email' => $company['email'],
            'founder' => ['@type' => 'Person', 'name' => $company['owner'], 'jobTitle' => $company['role']],
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => $company['street'],
                'postalCode' => $company['zip'],
                'addressLocality' => $company['town'],
                'addressCountry' => 'DE',
            ],
            'areaServed' => [$company['town'], 'Deutschland'],
            'knowsAbout' => ['ERP-Software', 'CRM-Software', 'Webdesign', 'Websites', 'App-Entwicklung für iOS und Android', 'Individualsoftware', 'Laravel', 'Swift', 'Kotlin'],
            'sameAs' => [$company['linkedin']],
        ];
    }

    /** @return array<string, mixed> */
    public static function website(): array
    {
        return [
            '@type' => 'WebSite',
            '@id' => self::url().'#website',
            'name' => config('company.name'),
            'url' => self::url(),
            'inLanguage' => 'de-DE',
            'publisher' => ['@id' => self::businessId()],
        ];
    }

    /**
     * @param  array<string, string>  $trail  label => path, from the home page to the current page
     * @return array<string, mixed>
     */
    public static function breadcrumbs(array $trail): array
    {
        $position = 0;

        return [
            '@type' => 'BreadcrumbList',
            'itemListElement' => array_map(
                function (string $label, string $path) use (&$position): array {
                    return ['@type' => 'ListItem', 'position' => ++$position, 'name' => $label, 'item' => self::url($path)];
                },
                array_keys($trail),
                $trail,
            ),
        ];
    }

    /** @return array<string, mixed> */
    public static function service(string $name, string $description): array
    {
        return [
            '@type' => 'Service',
            'name' => $name,
            'description' => $description,
            'url' => self::currentUrl(),
            'provider' => ['@id' => self::businessId()],
            'areaServed' => 'Deutschland',
        ];
    }

    /** @return array<string, mixed> */
    public static function article(string $headline, string $description, string $published): array
    {
        return [
            '@type' => 'Article',
            'headline' => $headline,
            'description' => $description,
            'datePublished' => $published,
            'dateModified' => $published,
            'inLanguage' => 'de-DE',
            'image' => self::shareImage()['url'],
            'mainEntityOfPage' => self::currentUrl(),
            'author' => ['@type' => 'Person', 'name' => config('company.owner'), 'url' => self::url('ueber-mich')],
            'publisher' => ['@id' => self::businessId()],
        ];
    }
}
