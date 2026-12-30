---
id: UC-006
name: importTour
title: Import the guided tour
actor: System
package: Tour
status: draft
origin: code
sourceOfTruth: code
requirement: RF-006
includes:
extends:
entryPoints:
interface: api
---

# UC-006 Import the guided tour

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/importTour/README.md) | [Design](../../../design/use-cases/importTour/README.md) | [Implementation](../../../implementation/use-cases/importTour/README.md) | [Tests](../../../implementation/use-cases/importTour/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | System |
| Package | Guided tour |
| Goal | Have the report explain itself the first time it is opened. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-006 |
| Domain entities | GuidedTour |

## Context

Moodle installs or updates the plugin. Then the tour is in the user tours of the site, where an administrator can change it or turn it off.

How it is done: [Take the guided tour](page:guides/guided-tour).

## Preconditions

- The site has the user tours of Moodle.

## Postconditions

- Success: The site has the tour once.
- Failure: The report works without a tour.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Installs or updates the plugin. | Looks for the tour by its name. |
| 2 |  | Adds it to the user tours. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 1 | The site already has the tour. | Leaves it as it is. | Step 0 |
| A2 | 1 | It is a new site and the user tours are not installed yet. | Leaves a task that adds it with the next cron. | Step 0 |
| A3 | 1 | The site does not have the user tours. | Adds nothing. | Step 0 |

## Business rules

| ID | Rule |
| --- | --- |
| RN-011 | The guided tour is added once. If the site already has it, changed or not, it stays as it is. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)
