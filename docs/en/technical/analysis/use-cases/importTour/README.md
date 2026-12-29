---
id: UC-006
name: importTour
title: Import the guided tour
status: draft
origin: code
sourceOfTruth: code
---

# UC-006 Import the guided tour — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/importTour/README.md) | **Analysis** | [Design](../../../design/use-cases/importTour/README.md) | [Implementation](../../../implementation/use-cases/importTour/README.md) | [Tests](../../../implementation/use-cases/importTour/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/importTour/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| System | boundary | Where Moodle or the cron starts it. |
| GuidedTourController | control | Adds the guided tour to the site. |
| GuidedTour | entity | The seven steps that present the report the first time it is opened. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | `findByName` returns it. |
| A2 | `postpone` leaves the task. |
| A3 | The control ends at once. |

## Collaboration

![Collaboration](./collaboration.svg)
