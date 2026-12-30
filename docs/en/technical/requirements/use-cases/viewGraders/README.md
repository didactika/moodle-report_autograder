---
id: UC-003
name: viewGraders
title: View who could grade each course
actor: Administrator
package: Graders
status: draft
origin: code
sourceOfTruth: code
requirement: RF-003
includes:
extends:
entryPoints:
interface: screens
---

# UC-003 View who could grade each course

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/viewGraders/README.md) | [Design](../../../design/use-cases/viewGraders/README.md) | [Implementation](../../../implementation/use-cases/viewGraders/README.md) | [Tests](../../../implementation/use-cases/viewGraders/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Administrator |
| Package | Graders |
| Goal | Find the courses where nobody can sign before the grades fail. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-003 |
| Domain entities | GraderCandidate, Capability |

## Context

The page **Graders by course** lists the courses with Autograder on, with who could sign in each.

How it is done: [Check who could grade](page:guides/administrators/graders-by-course).

## Preconditions

- The administrator has `report/autograder:viewsite`, and `report/autograder:viewcourse` in the course that opens.

## Postconditions

- Success: The administrator knows who would sign for each student.
- Failure: The course does not open.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Opens **Graders by course**. | Lists the courses with their state and the teachers who could sign. |
| 2 | Searches a course and opens it. | Shows **Who could grade here** and the first 12 students, each with who would sign. |
| 3 | Keeps only the students that nobody would grade. | Reads the students again and shows those. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 1 | No teacher can sign in a course. | Marks the course: only the fallback grader signs, or nobody does. | Step 2 |
| A2 | 2 | The administrator cannot read that course. | Refuses it. | Step 0 |
| A3 | 3 | No student matches. | Says that there are none. | Step 0 |

## Business rules

| ID | Rule |
| --- | --- |
| RN-006 | The plugin only reads: it never grades, and never changes a decision. |
| RN-009 | A list shows 12 rows a page, and offers 24, 48, 96 and all. All is up to 1,000 rows in the report and 2,000 in the graders page. |
| RN-012 | Each course of the graders page has one state: a teacher can sign, only the fallback grader can, or nobody can. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
