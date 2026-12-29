---
id: UC-002
name: viewSiteReport
title: View the report of the site
status: draft
origin: code
sourceOfTruth: code
---

# UC-002 View the report of the site — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/viewSiteReport/README.md) | [Analysis](../../../analysis/use-cases/viewSiteReport/README.md) | **Design** | [Implementation](../../../implementation/use-cases/viewSiteReport/README.md) | [Tests](../../../implementation/use-cases/viewSiteReport/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/viewSiteReport/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `index.php` | page | `index.php:77` |
| `settings.php` | link of the site reports | `settings.php:38` |
| `get_report::needs_a_filter` | method | `classes/external/get_report.php:213` |
| `filters::narrows_anything` | method | `classes/local/query/filters.php:250` |
| `report_query::filtered_scope` | method | `classes/local/query/report_query.php:279` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `report_autograder_get_report` | `cmid` = 0, `courseid` = 0, `filters` | `needsfilter` true with no rows, or the rows | `report/autograder:viewsite` is missing |

## Data touched

| Table or entity | Operation |
| --- | --- |
| `local_autograder_config`, `local_autograder_decision` | read |
| `course`, `course_modules`, `user`, `grade_grades` | read |
