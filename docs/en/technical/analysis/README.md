---
id: ANA
status: draft
origin: code
sourceOfTruth: code
---

# Analysis

## Analysis classes

Each use case has one boundary. Each main concept has a control, the only one that changes it. A boundary talks to controls, never to the concepts.

![Analysis classes](./class-diagram.svg)

### Reading the report

![Analysis classes of Reading the report](./class-diagram-reading.svg)

### Graders

![Analysis classes of Graders](./class-diagram-graders.svg)

### Guided tour

![Analysis classes of Guided tour](./class-diagram-tour.svg)

## Use-case realizations

| ID | Use case | Collaboration |
| --- | --- | --- |
| UC-001 | [View the report of an activity or a course](./use-cases/viewReport/README.md) | [collaboration](./use-cases/viewReport/collaboration.svg) |
| UC-002 | [View the report of the site](./use-cases/viewSiteReport/README.md) | [collaboration](./use-cases/viewSiteReport/collaboration.svg) |
| UC-003 | [View who could grade each course](./use-cases/viewGraders/README.md) | [collaboration](./use-cases/viewGraders/collaboration.svg) |
| UC-004 | [Narrow the report](./use-cases/narrowReport/README.md) | [collaboration](./use-cases/narrowReport/collaboration.svg) |
| UC-005 | [Grade a student from the report](./use-cases/gradeFromReport/README.md) | [collaboration](./use-cases/gradeFromReport/collaboration.svg) |
| UC-006 | [Import the guided tour](./use-cases/importTour/README.md) | [collaboration](./use-cases/importTour/collaboration.svg) |
