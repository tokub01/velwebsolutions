# VelWebSolutions

Website von VelWebSolutions (Tobias Kubina): Laravel 13 mit Blade, Tailwind CSS 4 und Alpine.js, gehostet auf Laravel Cloud.

## Aufbau

- **Angebot:** Websites in drei Festpreis-Paketen, bezahlt in drei Abschlägen (30 %, 40 %, 30 %), dazu auf Wunsch die
  monatliche Website-Pflege
- **Seiten:** `resources/views/pages/*.blade.php`, Routen in `routes/web.php` (reine `Route::view`-Routen; die Seiten
  des früheren Angebots wie `/leistungen` oder `/erp-software` leiten dauerhaft auf die Website-Seiten weiter)
- **Fakten:** Alles, was auf mehreren Seiten steht (Pakete, Abschläge, Website-Pflege, Stundensatz, Umsatzsteuer,
  Ablauf, Support, Hosting, Antwortzeit, Kontaktdaten), kommt aus `config/company.php`. Dort ändern, nicht in den
  einzelnen Seiten, damit Startseite, Preisseite, FAQ und Footer dasselbe sagen. Beträge rechnet, formatiert und
  versteuert nur `app/Pricing.php`, die Fragen und Antworten stehen in `app/Faqs.php`.
- **Neue Preise:** Nach einer Preisänderung auch die Vorschaubilder (`public/og-*.png`) neu erstellen, sie zeigen die
  Beträge als Bild.
- **Layout:** `resources/views/components/layouts/guest.blade.php` mit Header und Footer als Blade-Komponenten
- **Icons:** `<x-icon name="mail" />`, SVG-Pfade aus Lucide in `config/icons.php`; das Logo ist `<x-logo />`
- **Interaktivität (Alpine.js):** `resources/js/package-finder.js` (Paketfinder: Seitenzahl am Maßband, Paket, Preis
  und Abschläge), `contact-form.js` (Kontaktformular, füllt den Betreff bei `?paket=firmenwebsite&pflege=1` vor),
  `faq.js` (FAQ-Filter), `mobile-menu.js` (Ergänzungen zum Popover-Menü)
- **Kontaktformular:** Das Formular schickt die Felder als JSON an `POST /kontakt` (`ContactController`), der sie per
  Laravel Mail an `MAIL_CONTACT_ADDRESS` weiterleitet. Spamschutz ohne Drittanbieter: Honeypot-Feld, verschlüsselter
  Zeitstempel (mindestens 3 Sekunden) und Rate-Limit (5 Nachrichten in 10 Minuten je IP).

Es wird keine Datenbank benötigt. Sessions und CSRF-Schutz sind abgeschaltet (`bootstrap/app.php`), weil es keine Logins
gibt; die Website setzt deshalb keine eigenen Cookies und braucht kein Cookie-Banner.

## Design

Leitidee „nach Maß“: Dunkelblau für den Rahmen, Kobaltblau für alles Anklickbare und ein gelbes Maßband
für alles, was gemessen wird (Seiten, Abschläge, Dauer). Mobile first, hell und dunkel nach Geräteeinstellung. Farben,
Schrift und Bausteine (`wrap`, `on-night`, `btn`, `tape`, `invoice`, `weeks`, `input` …) stehen in
`resources/css/app.css`. Schrift ist Schibsted Grotesk (variabel, selbst gehostet). Die Website-Ansicht auf
„Website erstellen lassen“ ist ein in HTML gezeichnetes Beispiel mit erfundenen Daten. Bewegung kommt ohne Bibliothek aus:
View Transitions und natives Akkordeon; bei „Bewegung reduzieren“ entfallen die Animationen.

## Lokale Entwicklung

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
composer run dev
```

Für KI-gestützte Entwicklung ist [Laravel Boost](https://laravel.com/docs/boost) eingerichtet: Der MCP-Server steht in
`.mcp.json` (`php artisan boost:mcp`), die Richtlinien in `CLAUDE.md` bzw. `AGENTS.md`.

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

Alle Rechte vorbehalten, sofern nicht anders angegeben. Die Icons stammen aus [Lucide](https://lucide.dev) (ISC-Lizenz),
die Schrift [Schibsted Grotesk](https://github.com/schibsted/schibsted-grotesk) steht unter der SIL Open Font License (`resources/fonts/OFL.txt`).
