---
id: UC-004
name: narrowReport
title: Narrow the report
status: draft
origin: code
sourceOfTruth: code
---

# UC-004 Narrow the report — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/narrowReport/README.md) | [Analysis](../../../analysis/use-cases/narrowReport/README.md) | [Design](../../../design/use-cases/narrowReport/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/narrowReport/README.md#tests) |

Design: [README](../../../design/use-cases/narrowReport/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `report_autograder/ui/toolbar` | script | `amd/src/ui/toolbar.js:385` | yes |
| `filters::from_request` | method | `classes/local/query/filters.php:63` | yes |
| `search_filter_options::execute` | web service | `classes/external/search_filter_options.php:113` | yes |
| `report_query::apply_filters` | method | `classes/local/query/report_query.php:501` | yes |
| `report_query::status_counts` | method | `classes/local/query/report_query.php:77` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| The service honours the filters | main flow | `tests/external/get_report_test.php:246` | passing |
| The activity search finds a name | A1 | `tests/page_test.php:193` | passing |
| The search of every course is only for the site report | A1 | `tests/external/search_filter_options_test.php:36` | passing |
| The status filter follows what the reader sees | RN-003 | `tests/local/report_query_test.php:327` | passing |
| The days are those of the time zone of the reader | RN-010 | `tests/local/report_query_test.php:424` | passing |
| Choosing a group narrows the table | RN-004 | `tests/local/group_access_test.php:223` | passing |
| The number of each status is that of the rows its filter lists | RN-003, RN-008 | `tests/external/get_report_test.php:108` | passing |
| No automated test | A2, A3 |  | not run |
