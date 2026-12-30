---
id: UC-002
name: viewSiteReport
title: View the report of the site
status: draft
origin: code
sourceOfTruth: code
---

# UC-002 View the report of the site — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/viewSiteReport/README.md) | **Analysis** | [Design](../../../design/use-cases/viewSiteReport/README.md) | [Implementation](../../../implementation/use-cases/viewSiteReport/README.md) | [Tests](../../../implementation/use-cases/viewSiteReport/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/viewSiteReport/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| ViewSiteReportView | boundary | The page that the actor uses. |
| ScopeController | control | Knows the level of the report and asks for its capability. |
| FilterController | control | Reads the filters and searches their options. |
| ReportRowController | control | Reads a page of rows and prepares what each one shows. |
| Capability | entity | The permission to read a level of the report, or to see the failures. |
| Filter | entity | Something that narrows the rows: a name, a period, statuses, a course, an activity or a group. |
| ReportRow | entity | One student in one activity with Autograder on, as the reader sees it. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | `needsCourse` returns true. |
| A2 | `listRows` with the activity. |

## Collaboration

![Collaboration](./collaboration.svg)
