---
id: UC-004
name: narrowReport
title: Narrow the report
status: draft
origin: code
sourceOfTruth: code
---

# UC-004 Narrow the report — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/narrowReport/README.md) | [Analysis](../../../analysis/use-cases/narrowReport/README.md) | **Design** | [Implementation](../../../implementation/use-cases/narrowReport/README.md) | [Tests](../../../implementation/use-cases/narrowReport/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/narrowReport/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `StatusMenu` | React component | `js/esm/src/components/Filters.tsx:30` |
| `filters::from_request` | method | `classes/local/query/filters.php:63` |
| `search_filter_options::execute` | web service | `classes/external/search_filter_options.php:109` |
| `report_query::apply_filters` | method | `classes/local/query/report_query.php:501` |
| `report_query::status_counts` | method | `classes/local/query/report_query.php:77` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `report_autograder_search_filter_options` | `type` (`course`, `activity`, `anycourse`), `query`, `cmid`, `courseid`, `filtercourseid` | 30 options at most | the capability of the level is missing |
| `report_autograder_get_report` | `filters`: `searchname`, `grading_date_from`, `grading_date_to`, `status`, `courseid`, `cmid`, `groupid` | `data`, `totalrecords`, `statuscounts` | the capability of the level is missing |

## Data touched

| Table or entity | Operation |
| --- | --- |
| `local_autograder_config`, `local_autograder_decision` | read |
| `course`, `course_modules`, `user`, `groups_members` | read |
