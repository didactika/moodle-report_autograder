---
id: UC-004
name: narrowReport
title: Narrow the report
status: draft
origin: code
sourceOfTruth: code
---

# UC-004 Narrow the report — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/narrowReport/README.md) | **Analysis** | [Design](../../../design/use-cases/narrowReport/README.md) | [Implementation](../../../implementation/use-cases/narrowReport/README.md) | [Tests](../../../implementation/use-cases/narrowReport/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/narrowReport/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| NarrowReportView | boundary | The page that the actor uses. |
| FilterController | control | Reads the filters and searches their options. |
| ReportRowController | control | Reads a page of rows and prepares what each one shows. |
| Scope | entity | What the report covers: an activity, a course or the site. |
| ReportRow | entity | One student in one activity with Autograder on, as the reader sees it. |
| Status | entity | What the row says of the student: pending, autograded, graded by a teacher, failed, not autograded or not submitted. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | `searchOptions` returns them. |
| A2 | The view fixes the period before it asks. |
| A3 | `listRows` returns no rows. |

## Collaboration

![Collaboration](./collaboration.svg)
