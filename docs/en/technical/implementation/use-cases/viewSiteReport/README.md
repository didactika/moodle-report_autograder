---
id: UC-002
name: viewSiteReport
title: View the report of the site
status: draft
origin: code
sourceOfTruth: code
---

# UC-002 View the report of the site — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/viewSiteReport/README.md) | [Analysis](../../../analysis/use-cases/viewSiteReport/README.md) | [Design](../../../design/use-cases/viewSiteReport/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/viewSiteReport/README.md#tests) |

Design: [README](../../../design/use-cases/viewSiteReport/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `index.php` | page | `index.php:72` | yes |
| `settings.php` | link of the site reports | `settings.php:38` | yes |
| `get_report::needs_a_filter` | method | `classes/external/get_report.php:209` | yes |
| `filters::narrows_anything` | method | `classes/local/query/filters.php:250` | yes |
| `report_query::filtered_scope` | method | `classes/local/query/report_query.php:279` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| The site report waits for a filter | main flow, A1, RN-002 | `tests/external/get_report_test.php:193` | passing |
| The course and the site reports answer too | main flow | `tests/external/get_report_test.php:175` | passing |
| The site report covers every course | main flow | `tests/local/report_query_test.php:156` | passing |
| The extra columns show only where they mean something | main flow, step 3 | `tests/page_test.php:111` | passing |
| No automated test | A2 |  | not run |
