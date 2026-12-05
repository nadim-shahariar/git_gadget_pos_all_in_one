# Credits & Attribution

**git_gadget Pos All in One** is a rebranded, maintained edition of an existing commercial POS
codebase. This file records where the code came from so the history and licensing stay traceable.

## Upstream

| | |
| --- | --- |
| Product | Ultimate POS (CodeBase) |
| Version | 6.11 |
| Author | Ultimate Fosters — a brand of The Web Fosters |
| License | Codecanyon / Envato regular license |

The original copyright notices are intentionally preserved in-place: the license header of
`app/Http/Controllers/SellPosController.php` and the `lic1` / `pid` / `gitgadget_purchase_code` keys in
`config/author.php` still belong to the upstream product. Do not remove them — they are the
attribution the upstream license requires.

## What was rebranded in this edition

- Application name (`APP_NAME`, `config/app.php`), vendor block (`config/author.php`) and API
  documentation titles (`config/scribe.php`)
- All user-facing branding in Blade views, install screens and the installer landing page
- Backup archive prefix (`config/backup.php`) and the default uploads directory
- Composer package metadata and the demo seeder's business name / contact email
- Vendor store links on the installer screens now point at this repository instead of the upstream
  store; the serialized "available modules" catalogue was rewritten to match

## Upstream licence note

The upstream product is licensed per installation through Codecanyon. If you redistribute this
repository publicly, check the terms of that license first — a rebrand does not by itself grant
redistribution rights.
