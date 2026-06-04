# PHP 8.4 / PDO Migration Spec

**Branch:** `feature/php84-pdo-migration`
**Date:** 2026-06-04
**Scope:** `omnitext5/` module only — `banks5/` has no database.

---

## Summary of Changes

### Database Layer (mysql_* → PDO)

All deprecated `mysql_*` extension calls have been removed from the four files that used them. The application now uses PDO with parameterized prepared statements throughout.

| File | Status | Changes |
|------|--------|---------|
| `omnitext5/config.php` | Migrated | Replaced `mysql_connect()` + `mysql_select_db()` with `new PDO(...)` wrapped in try/catch. Short open tag `<?` replaced with `<?php`. Added `declare(strict_types=1)`. |
| `omnitext5/login.php` | Migrated | Replaced `mysql_escape_string()`, `mysql_query()`, `mysql_error()`, `mysql_num_rows()`, `mysql_fetch_assoc()` with a single PDO prepared statement + `fetch()`. Added `declare(strict_types=1)`. |
| `omnitext5/index.php` | Migrated | Replaced INSERT block (used `mysql_real_escape_string`, `mysql_query`, `mysql_insert_id`) with PDO prepared statement + `lastInsertId()`. Functions `showProgramsCurrent()` and `getSchoolName()` now use `global $pdo` and parameterized queries. `checkError()` updated to a no-op compatible stub. Added `declare(strict_types=1)`. |
| `omnitext5/adduser.php` | Migrated | Replaced INSERT, DELETE, and two UPDATE blocks with PDO prepared statements. Functions `showUsers()`, `showProgramsDrop()`, `showProgramsCurrent()`, `getSchoolName()` now use `global $pdo`. `checkError()` updated to no-op stub. Added `declare(strict_types=1)`. |

### PDF Libraries

No library code was changed. TODO comments were added to entry points where bundled libraries are required, to document the path to Composer-managed upgrades.

| Library | Bundle Location | Status | Action Taken |
|---------|-----------------|--------|--------------|
| DOMPDF (pre-namespace, ~2012) | `omnitext5/dompdf/` | Bundled, active | TODO comment added above `require_once` in `generate_report.php`. |
| TCPDF v5.8.032 | `omnitext5/tcpdf2/` | Bundled, active in `bankletter.php`, `parse10022011.php`; commented out in `parse.php` | TODO comments added in all three files. |
| TCPDF v6.x | `omnitext5/tcpdf6/` | Bundled, active in `parse.php` | Covered by TODO comment in `parse.php`. |
| TCPDF (extends) | `banks5/avery_labels.php` | `CRM_Utils_PDF_Label extends TCPDF` | TODO comment added above class definition. |
| FPDF v1.7 | `omnitext5/fpdf17/` | Bundled, NOT actively required by any scanned application file | No changes; flagged below. |
| MPDF v5.7 | `omnitext5/MPDF57/` | Bundled, NOT actively required by any scanned application file | No changes; flagged below. |

### `declare(strict_types=1)` Coverage

| File | strict_types added |
|------|--------------------|
| `omnitext5/config.php` | Yes |
| `omnitext5/login.php` | Yes |
| `omnitext5/index.php` | Yes |
| `omnitext5/adduser.php` | Yes |
| `omnitext5/generate_report.php` | Yes |
| `omnitext5/bankletter.php` | Yes |
| `omnitext5/parse.php` | **No** — see flags |
| `omnitext5/parse10022011.php` | **No** — see flags |

---

## FLAGS / Manual Review Required

### FLAG 1 — `parse.php` and `parse10022011.php`: strict_types NOT added
Both files are large legacy files (~5200 and ~5050 lines respectively) with heavy type coercion throughout (loose string-to-int comparisons, implicit casts, string arithmetic). Adding `declare(strict_types=1)` would likely cause fatal errors at runtime without a full audit. These files are flagged for a separate, dedicated migration pass.

### FLAG 2 — `parse.php` uses two TCPDF bundles (tcpdf2 and tcpdf6)
`parse.php` has the `tcpdf2/` require lines commented out and `tcpdf6/` as the active bundle. `parse10022011.php` still uses `tcpdf2/`. These are different versions of the same library loaded in the same application. Before moving to Composer, confirm which version is correct for each file and unify on one version.

### FLAG 3 — FPDF v1.7 (`omnitext5/fpdf17/`) is bundled but not required
No active `require_once` pointing to `omnitext5/fpdf17/` was found in scanned files. Either this bundle is dead code that can be deleted, or it is loaded from a file not yet scanned (e.g., inside `report_pages/`). Verify before removing.

### FLAG 4 — MPDF v5.7 (`omnitext5/MPDF57/`) is bundled but not required
Same as FLAG 3. No active `require_once` found. The CLAUDE.md notes it is bundled but not actively required. Confirm and remove if unused.

### FLAG 5 — Hardcoded absolute production paths
Several files reference `/homepages/40/d309165711/htdocs/` (e.g., `generate_report.php` line 25, `bankletter.php`). These paths are incompatible with local development and will cause silent failures when resolving includes or writing files. These must be updated per environment or moved to a config constant.

### FLAG 6 — `mysql_*` extension may appear in other files not audited
The migration audited the four files known to use `mysql_*`. A full codebase grep should be run to confirm no other files contain `mysql_connect`, `mysql_query`, or related calls. Candidate files: `post.php`, `parseMultipleTexttry.php`, `parse.php`, `parse10022011.php`, any files in `report_pages/`.

Recommended check:
```bash
grep -rn "mysql_" omnitext5/ --include="*.php" | grep -v "backups/"
```

### FLAG 7 — Passwords stored in plaintext
The `login.php` migration preserves the original behavior: passwords are compared as plaintext strings against the database. No password hashing (e.g., `password_hash()` / `password_verify()`) is in place. This is a security vulnerability that should be addressed separately from the PHP version migration.

### FLAG 8 — `index.php` INSERT uses column name `name` not `firstname`
The original `index.php` INSERT used column `` `name` `` while `adduser.php` used `` `firstname` ``. This inconsistency was preserved exactly as-is in the migration. Verify which column name is correct in the `users` table schema before deploying.

### FLAG 9 — `bankletter.php` is in `omnitext5/` but TCPDF bundle path is `tcpdf2/`
The `omnitext5/bankletter.php` file requires `tcpdf2/config/lang/eng.php`. Verify that `omnitext5/tcpdf2/` exists and is the intended bundle (not `banks5/tcpdf2/`). The CLAUDE.md notes TCPDF at `banks5/tcpdf2/`; check whether `bankletter.php` is actually served from `banks5/` and symlinked, or is a separate copy.

### FLAG 10 — `session_start()` in `login.php` placement
The original `login.php` called `session_start()` inside `config.php` (via `header.php` include). The new version calls it directly in `login.php`. Ensure `header.php` does not also call `session_start()` when included by other pages, to avoid "session already started" warnings under PHP 8.4 strict error reporting.

---

## Composer Migration Path (PDF Libraries)

When ready to remove bundled PDF libraries:

```bash
composer require dompdf/dompdf
composer require tecnickcom/tcpdf
```

After installing via Composer:
- **DOMPDF**: replace `new DOMPDF()` with `new \Dompdf\Dompdf()`, remove `dompdf_config.inc.php` require, use `$dompdf->getOptions()->setIsRemoteEnabled(true)`.
- **TCPDF**: the class name and API remain largely compatible; update require lines to `vendor/autoload.php`.
- Delete `omnitext5/dompdf/`, `omnitext5/tcpdf2/`, `omnitext5/tcpdf6/` after verifying tests pass.
- Evaluate whether `omnitext5/fpdf17/` and `omnitext5/MPDF57/` are needed before deleting.
