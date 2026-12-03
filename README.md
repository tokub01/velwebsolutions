# VelWebSolutions

Website von VelWebSolutions (Tobias Kubina): Laravel 13 mit Blade, Tailwind CSS 4 und Alpine.js. Die Seite ist ein 1:1-Umbau
der früheren Nuxt-Version und läuft auf Laravel Cloud.

## Aufbau

- **Seiten:** `resources/views/pages/*.blade.php`, Routen in `routes/web.php` (reine `Route::view`-Routen)
- **Layout:** `resources/views/components/layouts/guest.blade.php` mit Header, Footer und Cookie-Banner als
  Blade-Komponenten
- **Icons:** `<x-icon name="mail" />`, SVG-Pfade aus Lucide in `config/icons.php`
- **Interaktivität (Alpine.js):** `resources/js/consent.js` (Cookie-Einwilligung), `contact-form.js` (Kontaktformular),
  `faq.js` (FAQ-Filter)
- **Kontaktformular:** Versand direkt aus dem Browser über EmailJS, geschützt durch unsichtbares reCAPTCHA. Beide
  Skripte laden erst nach Einwilligung. Nach dem Versand sperrt eine Wartezeit von 5 Minuten das Formular.

Es wird keine Datenbank benötigt. Sessions und CSRF-Schutz sind abgeschaltet (`bootstrap/app.php`), weil kein Formular an
Laravel sendet; die Seiten setzen deshalb keine Cookies außer der Einwilligung aus dem Cookie-Banner.

## Lokale Entwicklung

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
composer run dev
```

## Konfiguration

| Variable | Zweck |
|---|---|
| `EMAILJS_SERVICE_ID`, `EMAILJS_TEMPLATE_ID`, `EMAILJS_PUBLIC_KEY` | EmailJS-Versand des Kontaktformulars |
| `RECAPTCHA_SITE_KEY` | reCAPTCHA v2 (unsichtbar) für das Kontaktformular |

Alle vier Werte sind öffentlich (sie stehen im HTML der Kontaktseite) und werden zur Laufzeit gelesen, ein Rebuild ist
nach einer Änderung nicht nötig.

## Tests

```bash
php artisan test
vendor/bin/pint --test
```

## Deployment (Laravel Cloud)

- Build: `composer install --no-dev` und `npm ci && npm run build`
- Kein Deploy-Befehl nötig (keine Migrationen)
- Umgebungsvariablen wie oben, dazu `APP_KEY`, `CACHE_STORE=file`, `QUEUE_CONNECTION=sync`

## Lizenz

Alle Rechte vorbehalten, sofern nicht anders angegeben. Die Icons stammen aus [Lucide](https://lucide.dev) (ISC-Lizenz).
