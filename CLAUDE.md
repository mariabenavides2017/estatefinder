# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Running the Application

This is a legacy PHP application with no build system or package manager. Run it with PHP's built-in server or Apache/MAMP:

```bash
# From the repo root
php -S localhost:8000

# Then navigate to:
# http://localhost:8000/omnitext5/login.php  (Level 1)
# http://localhost:8000/banks5/             (Level 2)
```

Database credentials and connection are configured in `omnitext5/config.php`. Update `$dbhost`, `$dbuser`, `$dbpass`, and `$dbname` to point to a local MySQL instance. The app uses the deprecated `mysql_*` extension — it requires PHP 5.x or a compatibility shim.

Absolute file paths in several files (e.g., `bankletter.php`, `generate_report.php`) reference the production server path `/homepages/40/d309165711/htdocs/`. These need updating for local development.

## Architecture

The app has two independent modules sharing a common purpose: finding estate assets for deceased persons.

### `omnitext5/` — Level 1 Search (text/PDF parsing)

Entry point is `login.php` → `index.php`. The auth flow uses PHP sessions with `$_SESSION['userID']`.

Key request flow:
1. User uploads a text file via `parseMultipleTexttry.php` or `parse.php`
2. The parser extracts structured data from unstructured text (estate search reports)
3. `generate_report.php` assembles HTML from page partials in `report_pages/` and converts to PDF via DOMPDF (bundled at `omnitext5/dompdf/`)
4. `print_letters.php` renders a table of parsed persons with PDF download links
5. Alternate PDF generation via MPDF57 (bundled at `omnitext5/MPDF57/`)

`config.php` is the central config: DB connection, email addresses, file paths, and the US states array used across pages.

`header.php` / `footer.php` wrap every page; they start the session and load CSS/JS assets.

### `banks5/` — Level 2 Search (bank letter generation)

No database — operates entirely on PHP sessions. Entry point is `index.php`.

Key request flow:
1. User uploads a CSV of persons; `index.php` parses it into `$_SESSION["persons"]` (a 2D array keyed by row number, then column index)
2. `print_letters.php` renders the session data as a table with per-person PDF and label links
3. `bankletter.php` takes a person index + address from the request, calls `GoogleBankData::getBanks()` to find nearby banks via Google Maps Places API, then generates letters
4. Letter content comes from three template files: `text_bank_letter.php`, `text_client_letter.php`, `text_insurance_letter.php`
5. `avery_labels.php` generates printable Avery mailing label sheets
6. `getbanks.php` is a standalone endpoint that returns plain-text bank listings for a given ZIP

`GoogleBankData.php` wraps the Google Geocode and Places APIs. The API key is hardcoded in the class — update `$GOOGLE_KEY` if the key rotates. Default search radius is 10 miles (16100 meters).

### CSV column mapping (`banks5`)

The `$_SESSION["persons"][$row]` array uses numeric column indices from the CSV. Key indices referenced in `bankletter.php` and `print_letters.php`:
- `[0]`, `[1]`, `[2]` — name parts
- `[4]`, `[5]` — city, state
- `[29]` — ZIP/address used for bank lookup

## Notes

- The `mysql_*` extension is removed in PHP 7+. Any work on this codebase either targets PHP 5.x or requires migrating to `mysqli` or PDO.
- Session-based auth in `omnitext5` is partially disabled (login redirect is commented out in `header.php`).
- `backups/` subdirectories contain older versions of files; they are not active code.
- `issues_04292014/` contains archived debug artifacts from 2014 and is not active code.
