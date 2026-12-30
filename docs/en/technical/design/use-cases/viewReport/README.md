---
id: UC-001
name: viewReport
title: View the report of an activity or a course
status: draft
origin: code
sourceOfTruth: code
---

# UC-001 View the report of an activity or a course — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/viewReport/README.md) | [Analysis](../../../analysis/use-cases/viewReport/README.md) | **Design** | [Implementation](../../../implementation/use-cases/viewReport/README.md) | [Tests](../../../implementation/use-cases/viewReport/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/viewReport/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `index.php` | page | `index.php:77` |
| `report_autograder/main` | script | `amd/src/main.js:186` |
| `get_report::execute` | web service | `classes/external/get_report.php:103` |
| `report_query::rows` | method | `classes/local/query/report_query.php:106` |
| `group_access::for_scope` | method | `classes/local/groups/group_access.php:100` |
| `row_formatter::format_all` | method | `classes/local/format/row_formatter.php:43` |
| `provisional_grade::for_row` | method | `classes/local/format/provisional_grade.php:46` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `report_autograder_get_report` | `cmid`, `courseid`, `filters`, `sortcolumn`, `sortdir`, `page`, `limit`, `withtotal` | `data`, `totalrecords`, `statuscounts`, `needsfilter` | the capability of the level is missing |

## Data touched

| Table or entity | Operation |
| --- | --- |
| `local_autograder_config`, `local_autograder_decision` | read |
| `user`, `user_enrolments`, `role_assignments`, `groups_members` | read |
| `grade_items`, `grade_grades` | read |
