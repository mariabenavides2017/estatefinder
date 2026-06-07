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

Database credentials and connection are configured in `omnitext5/config.php`. Current credentials target a local Docker MySQL container (`host=mysql`, `dbname=sakila`, `user=root`, `password=secret`). The codebase has been migrated from the deprecated `mysql_*` extension to PDO (see `MIGRATION_SPEC.md`).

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

#### `parse.php` file upload inputs

The form at the bottom of `parse.php` presents two upload fields processed on the same POST:

| Input name | Expected file type | Purpose |
|---|---|---|
| `myFile` | **Plain text (`.txt`)** | Level 1 estate search report — unstructured text from a skip-trace / asset-search provider. Read with `file_get_contents()`, then parsed by a large set of `strpos()` / regex patterns that extract name, SSN, address, employment, vehicles, real property, bank accounts, etc. Line endings are normalised and non-ASCII characters stripped before parsing. |
| `level2file` | **CSV (`.csv`)** | Level 2 persons list — one row per person, header row skipped. Parsed with `fgetcsv()` into `$_SESSION["persons"][$row][$colIndex]`. Key columns: `[2]` deceased name, `[3]` SSN, `[6]`+`[7]` contact name, `[8]`–`[11]` contact address. |

> **Not interchangeable:** `myFile` must be raw text, not a PDF or CSV. `level2file` must be a comma-delimited CSV with the expected column layout.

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

- **PDO migration done** — all `mysql_*` calls replaced with PDO prepared statements (June 2026). See `MIGRATION_SPEC.md` for full details and remaining flags.
- **Database schema** — `create_tables.sql` at the repo root creates the four required tables (`users`, `institutions`, `grad_programs`, `institution_program`). Paste it into phpMyAdmin or run via CLI.
- Session-based auth in `omnitext5` is partially disabled (login redirect is commented out in `header.php`).
- `backups/` subdirectories contain older versions of files; they are not active code.
- `issues_04292014/` contains archived debug artifacts from 2014 and is not active code.
- Bundled PDF libraries (DOMPDF ~2012, TCPDF v5.8.032, FPDF v1.7, MPDF v5.7) are not Composer-managed. TODO comments mark each include site — replace with `composer require` before deploying on PHP 8.x.
