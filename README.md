# CRUD Fietsen

Korte instructies voor setup, development en testen van deze eenvoudige CRUD-app.

## Vereisten
- PHP >= 7.4
- Composer
- Optioneel: webserver (Apache/XAMPP) voor handmatige acceptatietests

## Installatie
1. Clone of download dit project.
2. In de projectroot run:

```bash
composer install
composer dump-autoload
```

3. Zorg dat `vendor/` is genegeerd door Git (er staat een `.gitignore` met `vendor/`).

## Configuratie
- De applicatie leest DB-gegevens uit environment-variabelen (aanbevolen):
  - `DB_HOST` (default: `127.0.0.1`)
  - `DB_USER` (default: `root`)
  - `DB_PASS` (default: empty)
  - `DB_NAME` (default: `fietsen`)
- Voor tests gebruiken we SQLite in-memory of een test-SQLite-file (zie tests/).

## Autoloading / Namespacing
- Klassen staan onder `src/` met namespace `App\` (PSR-4). `composer.json` bevat de benodigde configuratie.
- Vergeet niet `composer dump-autoload` te draaien na het toevoegen van nieuwe klassen.

## Unit tests (PHPUnit)
- Run alle unit tests:

```bash
composer test
# of
vendor/bin/phpunit
```

- Testbestanden staan in `tests/` en gebruiken SQLite in-memory om de database niet te raken.
- Bewijs en logs staan in `tests/evidence/`.

## Acceptatietest (automatisch)
- Er is een acceptatietest-script dat de CRUD-workflow simuleert en bewijs genereert:

```bash
php tests/acceptatie/run_acceptatie.php
```

- Het script maakt bestanden in `tests/evidence/` (HTML snapshots, log en PNG als GD aanwezig).
- Het testverslag staat in `tests/acceptatie/verslag.md` en wordt automatisch bijgewerkt met timestamp en resultaten.

## Manual acceptance (web)
- Voor handmatige acceptatietests, start je lokale webserver en bezoek bijvoorbeeld:
  - `http://localhost/firtscrud20266/src/insert.php` (voor Create)
  - `http://localhost/firtscrud20266/src/index.php` (voor Read)
  - `src/update.php` en `src/delete.php` voor Update/Delete

Maak screenshots en plaats ze in `tests/evidence/` met de namen `acceptatie_create.png`, `acceptatie_read.png`, `acceptatie_update.png` en `acceptatie_delete.png`.

## Overig
- Als je hulp wilt met het aanpassen van de database of het toevoegen van functionaliteit, laat het weten.
