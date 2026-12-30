---
id: UC-003
name: viewGraders
title: View who could grade each course
status: draft
origin: code
sourceOfTruth: code
---

# UC-003 View who could grade each course — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/viewGraders/README.md) | **Analysis** | [Design](../../../design/use-cases/viewGraders/README.md) | [Implementation](../../../implementation/use-cases/viewGraders/README.md) | [Tests](../../../implementation/use-cases/viewGraders/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/viewGraders/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| ViewGradersView | boundary | The page that the actor uses. |
| GraderCandidateController | control | Says who could sign in a course and for a student. |
| ScopeController | control | Knows the level of the report and asks for its capability. |
| GraderCandidate | entity | A teacher who could sign the grades of a course, or the fallback grader of the site. |
| Capability | entity | The permission to read a level of the report, or to see the failures. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | `listCourses` gives the state. |
| A2 | `checkAccess` raises an error. |
| A3 | `findForStudents` returns nothing. |

## Collaboration

![Collaboration](./collaboration.svg)
