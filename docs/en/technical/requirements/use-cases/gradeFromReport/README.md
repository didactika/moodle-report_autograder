---
id: UC-005
name: gradeFromReport
title: Grade a student from the report
actor: Teacher
package: Graders
status: draft
origin: code
sourceOfTruth: code
requirement: RF-005
includes:
extends:
entryPoints:
interface: screens
---

# UC-005 Grade a student from the report

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/gradeFromReport/README.md) | [Design](../../../design/use-cases/gradeFromReport/README.md) | [Implementation](../../../implementation/use-cases/gradeFromReport/README.md) | [Tests](../../../implementation/use-cases/gradeFromReport/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Teacher |
| Package | Graders |
| Goal | Reach the grading screen of a student without looking for them again. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-005 |
| Domain entities | ReportRow, Scope |

## Context

Each row of the report of an assignment or a forum has **Grade user**. The grade is given in the screen of the activity, not in the report.

How it is done: [Read the report of an activity](page:guides/teachers/activity-report).

## Preconditions

- The report of an activity is open.

## Postconditions

- Success: The grading screen of the activity opens on that student.
- Failure: The row offers no grading.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Opens the report of an assignment. | Checks that the teacher can grade it and adds **Grade user** to each row. |
| 2 | Selects **Grade user**. | Opens the grading screen of the assignment on that student. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 1 | It is the report of a forum with whole forum grading. | Opens the grading of the forum over the report. | Step 0 |
| A2 | 1 | It is another type, another level, or the teacher cannot grade. | Leaves the rows without the action. | Step 0 |

## Business rules

| ID | Rule |
| --- | --- |
| RN-006 | The plugin only reads: it never grades, and never changes a decision. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
