---
id: CFG
status: draft
origin: code
sourceOfTruth: code
---

# Project configuration

| Item | Value |
| --- | --- |
| Language | PHP 8.3 or later, TypeScript, SCSS |
| Framework | Moodle 5.3 (`version.php:33`) |
| Dependency | `local_autograder` 2026101902 or later (`version.php:38`) |
| Persistence | None of its own; reads the tables of Autograder and Moodle |
| Tests | PHPUnit, Behat |
| Build | The React and SCSS build of Moodle |
| Continuous integration | `.github/workflows/ci.yml` |

## Site settings

The plugin has none. `settings.php:38` only adds its two links to the reports of the site, as [Settings](page:reference/settings) says.

## Environment variables

None: the plugin only reads the configuration of Moodle.
