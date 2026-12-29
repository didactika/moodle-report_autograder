---
id: UC-001
name: viewReport
title: View the report of an activity or a course
status: draft
origin: code
sourceOfTruth: code
---

# UC-001 View the report of an activity or a course — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/viewReport/README.md) | **Analysis** | [Design](../../../design/use-cases/viewReport/README.md) | [Implementation](../../../implementation/use-cases/viewReport/README.md) | [Tests](../../../implementation/use-cases/viewReport/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/viewReport/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| ViewReportView | boundary | The page that the actor uses. |
| ScopeController | control | Knows the level of the report and asks for its capability. |
| ReportRowController | control | Reads a page of rows and prepares what each one shows. |
| Capability | entity | The permission to read a level of the report, or to see the failures. |
| GroupAccess | entity | The groups whose students the reader can see in an activity. |
| ReportRow | entity | One student in one activity with Autograder on, as the reader sees it. |
| Status | entity | What the row says of the student: pending, autograded, graded by a teacher, failed, not autograded or not submitted. |
| GraderCandidate | entity | A teacher who could sign the grades of a course, or the fallback grader of the site. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | `checkAccess` raises an error. |
| A2 | `findVisible` returns no group. |
| A3 | `findFor` returns nobody. |
| A4 | `translateDecision` hides the failure. |

## Collaboration

![Collaboration](./collaboration.svg)
