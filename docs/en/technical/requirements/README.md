---
id: REQ
status: draft
origin: code
sourceOfTruth: code
---

# Requirements

## Index

- [Vision](./vision.md)
- [Actors](./actors.md)
- [Requirements catalogue](./requirements.md)

## Use cases

<!-- use-cases:start -->

6 use cases, 3 actors.

| ID | Use case | Actor | Package | Requirement | Analysis | Design | Implementation | Status |
| --- | --- | --- | --- | --- | --- | --- | --- | --- |
| UC-001 | [View the report of an activity or a course](./use-cases/viewReport/README.md) | [Teacher](./context-teacher.svg) | Reading | RF-001 | [card](../analysis/use-cases/viewReport/README.md) | [card](../design/use-cases/viewReport/README.md) | [card](../implementation/use-cases/viewReport/README.md) | draft |
| UC-002 | [View the report of the site](./use-cases/viewSiteReport/README.md) | [Administrator](./context-administrator.svg) | Reading | RF-002 | [card](../analysis/use-cases/viewSiteReport/README.md) | [card](../design/use-cases/viewSiteReport/README.md) | [card](../implementation/use-cases/viewSiteReport/README.md) | draft |
| UC-003 | [View who could grade each course](./use-cases/viewGraders/README.md) | [Administrator](./context-administrator.svg) | Graders | RF-003 | [card](../analysis/use-cases/viewGraders/README.md) | [card](../design/use-cases/viewGraders/README.md) | [card](../implementation/use-cases/viewGraders/README.md) | draft |
| UC-004 | [Narrow the report](./use-cases/narrowReport/README.md) | [Teacher](./context-teacher.svg), [Administrator](./context-administrator.svg) | Reading | RF-004 | [card](../analysis/use-cases/narrowReport/README.md) | [card](../design/use-cases/narrowReport/README.md) | [card](../implementation/use-cases/narrowReport/README.md) | draft |
| UC-005 | [Grade a student from the report](./use-cases/gradeFromReport/README.md) | [Teacher](./context-teacher.svg) | Graders | RF-005 | [card](../analysis/use-cases/gradeFromReport/README.md) | [card](../design/use-cases/gradeFromReport/README.md) | [card](../implementation/use-cases/gradeFromReport/README.md) | draft |
| UC-006 | [Import the guided tour](./use-cases/importTour/README.md) | [System](./context-system.svg) | Tour | RF-006 | [card](../analysis/use-cases/importTour/README.md) | [card](../design/use-cases/importTour/README.md) | [card](../implementation/use-cases/importTour/README.md) | draft |

### Use-case diagram

![Use cases](./use-case-overview.svg)

### By actor

#### Administrator

![Administrator](./use-cases-administrator.svg)

#### System

![System](./use-cases-system.svg)

#### Teacher

![Teacher](./use-cases-teacher.svg)

<!-- use-cases:end -->

## Conventions

- The context diagram of an actor shows the situations it can be in; each arrow is a use case.
- The specification of a use case is a conversation between the actor and the system: the thick line is the main flow, the dashed one an alternative and the dotted one the way out. The codes `A1`, `A2`... are those of its alternative flows.
