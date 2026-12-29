---
id: CFG
status: draft
origin: code
sourceOfTruth: code
---

# Project configuration

| Item | Value |
| --- | --- |
| Language | PHP 7.4 or later, JavaScript, CSS |
| Framework | Moodle 4.0 to 5.2 (`version.php:33`) |
| Dependency | `local_autograder` 2026101402 or later (`version.php:38`) |
| Persistence | None of its own; reads the tables of Autograder and Moodle |
| Tests | PHPUnit |
| Build | Grunt of Moodle, for the AMD scripts |
| Continuous integration | `.github/workflows/ci.yml` |

## Site settings

The plugin has none. `settings.php:38` only adds its two links to the reports of the site, as [Settings](page:reference/settings) says.

## Environment variables

None: the plugin only reads the configuration of Moodle.
