---
id: UC-001
name: viewReport
title: View the report of an activity or a course
status: draft
origin: code
sourceOfTruth: code
---

# UC-001 View the report of an activity or a course — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/viewReport/README.md) | [Analysis](../../../analysis/use-cases/viewReport/README.md) | [Design](../../../design/use-cases/viewReport/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/viewReport/README.md#tests) |

Design: [README](../../../design/use-cases/viewReport/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `index.php` | page | `index.php:72` | yes |
| `Report` | React component | `js/esm/src/Report.tsx:59` | yes |
| `get_report::execute` | web service | `classes/external/get_report.php:99` | yes |
| `report_query::rows` | method | `classes/local/query/report_query.php:106` | yes |
| `group_access::for_scope` | method | `classes/local/groups/group_access.php:100` | yes |
| `row_formatter::format_all` | method | `classes/local/format/row_formatter.php:43` | yes |
| `provisional_grade::for_row` | method | `classes/local/format/provisional_grade.php:46` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| The report lists every student with their status | main flow | `tests/behat/report.feature:38` | passing |
| The report of an activity lists every student | main flow, RN-001 | `tests/local/report_query_test.php:101` | passing |
| The report of a course covers its activities | main flow | `tests/local/report_query_test.php:136` | passing |
| Who may not see the report is refused | A1 | `tests/external/get_report_test.php:292` | passing |
| A teacher in no group sees no students | A2, RN-004 | `tests/local/group_access_test.php:191` | passing |
| A row that nobody can grade says so | A3 | `tests/local/prospective_grader_test.php:100` | passing |
| Failures can be filtered only by those who see them | A4, RN-003 | `tests/local/report_query_test.php:351` | passing |
| A pending row names the teacher who will sign | RN-005 | `tests/local/prospective_grader_test.php:85` | passing |
| A restricted activity lists only the students it admits | RN-007 | `tests/local/availability_access_test.php:37` | passing |
| A forum with two scales promises the whole forum grade | RN-005 | `tests/local/provisional_grade_test.php:102` | passing |
