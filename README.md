# VelWebSolutions

Website von VelWebSolutions (Tobias Kubina): Laravel 13 mit Blade, Tailwind CSS 4 und Alpine.js. Die Seite ist ein 1:1-Umbau
der früheren Nuxt-Version und läuft auf Laravel Cloud.

## Aufbau

- **Seiten:** `resources/views/pages/*.blade.php`, Routen in `routes/web.php` (reine `Route::view`-Routen)
- **Layout:** `resources/views/components/layouts/guest.blade.php` mit Header und Footer als Blade-Komponenten
- **Icons:** `<x-icon name="mail" />`, SVG-Pfade aus Lucide in `config/icons.php`
- **Interaktivität (Alpine.js):** `resources/js/contact-form.js` (Kontaktformular), `faq.js` (FAQ-Filter)
- **Kontaktformular:** Das Formular schickt die Felder als JSON an `POST /kontakt` (`ContactController`), der sie per
  Laravel Mail an `MAIL_CONTACT_ADDRESS` weiterleitet. Spamschutz ohne Drittanbieter: Honeypot-Feld, verschlüsselter
  Zeitstempel (mindestens 3 Sekunden) und Rate-Limit (5 Nachrichten in 10 Minuten je IP).

Es wird keine Datenbank benötigt. Sessions und CSRF-Schutz sind abgeschaltet (`bootstrap/app.php`), weil es keine Logins
gibt; die Website setzt deshalb keine eigenen Cookies und braucht kein Cookie-Banner.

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
| `MAIL_MAILER`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD` | Versand über Resend per SMTP (`smtp.resend.com`, Port 587, Benutzer `resend`, API-Schlüssel als Passwort) |
| `MAIL_FROM_ADDRESS` | Absender auf der bei Resend verifizierten Domain velwebsolutions.de |
| `MAIL_CONTACT_ADDRESS` | Postfach, an das das Kontaktformular schickt |
| `CACHE_STORE=file` | Speicher für das Rate-Limit, ohne Datenbank |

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
