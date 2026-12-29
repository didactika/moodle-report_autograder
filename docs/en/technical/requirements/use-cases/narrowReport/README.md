---
id: UC-004
name: narrowReport
title: Narrow the report
actor: Teacher, Administrator
package: Reading
status: draft
origin: code
sourceOfTruth: code
requirement: RF-004
includes:
extends:
entryPoints:
interface: screens
---

# UC-004 Narrow the report

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/narrowReport/README.md) | [Design](../../../design/use-cases/narrowReport/README.md) | [Implementation](../../../implementation/use-cases/narrowReport/README.md) | [Tests](../../../implementation/use-cases/narrowReport/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Teacher, Administrator |
| Package | Reading the report |
| Goal | Find the students that matter among many. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-004 |
| Domain entities | Filter, ReportRow, Status, GroupAccess, Scope |

## Context

The bar over the table has a search and a menu for each filter: **Status**, **Grading date**, the groups, the activity and the course, as the level needs.

How it is done: [Follow a whole course](page:guides/teachers/course-report).

## Preconditions

- The report is open.

## Postconditions

- Success: The table shows the students that match, with their total.
- Failure: The table keeps the rows it had.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Types a name in **Search**, or chooses a value in a menu. | Asks for the first page again, with the total and the number of students of each status. |
| 2 |  | Shows the rows and marks the menus in use. |
| 3 | Clears a menu with its cross, or all with **Clear every filter**. | Shows the first page again. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 1 | The filter is a course or an activity. | Offers up to 30 that match what is typed, among those that the reader can see. | Step 1 |
| A2 | 1 | The first day of the period is after the last. | Moves the other end to the same day. | Step 1 |
| A3 | 2 | No student matches. | Says so and leaves the filters on. | Step 3 |

## Business rules

| ID | Rule |
| --- | --- |
| RN-002 | The site report shows rows only when a course or an activity is chosen, so it never asks about every enrolment of the site at once. |
| RN-003 | Only those with `report/autograder:viewfailed` see the failures and their reasons. The others see those students as not autograded. |
| RN-004 | In an activity with separate groups, a teacher sees only the students of the groups they can see. |
| RN-008 | The number of students of each status takes in every other filter, but not the status. It is the number of rows that the filter of that status lists. |
| RN-009 | A list shows 12 rows a page, and offers 24, 48, 96 and all. All is up to 1,000 rows in the report and 2,000 in the graders page. |
| RN-010 | The days of a period are those of the time zone of the reader. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
