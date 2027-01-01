<?php

namespace App;

/**
 * The structured data (schema.org) that search engines read: who runs the site, where a page sits in it and what it
 * offers. The facts come from config/company.php, so they cannot contradict the text of the pages.
 */
class Seo
{
    /** The picture that link previews show. The number makes platforms that cached an older one fetch it again. */
    public const SHARE_IMAGE = 'og-image.png?v=2';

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
            'url' => self::url(),
            'image' => self::url(self::SHARE_IMAGE),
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
            'image' => self::url(self::SHARE_IMAGE),
            'mainEntityOfPage' => self::currentUrl(),
            'author' => ['@type' => 'Person', 'name' => config('company.owner'), 'url' => self::url('ueber-mich')],
            'publisher' => ['@id' => self::businessId()],
        ];
    }
}
