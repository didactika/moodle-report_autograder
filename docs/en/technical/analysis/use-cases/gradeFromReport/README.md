---
id: UC-005
name: gradeFromReport
title: Grade a student from the report
status: draft
origin: code
sourceOfTruth: code
---

# UC-005 Grade a student from the report — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/gradeFromReport/README.md) | **Analysis** | [Design](../../../design/use-cases/gradeFromReport/README.md) | [Implementation](../../../implementation/use-cases/gradeFromReport/README.md) | [Tests](../../../implementation/use-cases/gradeFromReport/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/gradeFromReport/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| GradeFromReportView | boundary | The page that the actor uses. |
| GradeFromReportController | control | Knows how to open the grading screen of each type of activity. |
| Scope | entity | What the report covers: an activity, a course or the site. |
| ReportRow | entity | One student in one activity with Autograder on, as the reader sees it. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | `openGrading` for the forum. |
| A2 | `canGrade` returns false. |

## Collaboration

![Collaboration](./collaboration.svg)
