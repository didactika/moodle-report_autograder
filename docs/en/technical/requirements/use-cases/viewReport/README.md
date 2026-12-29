---
id: UC-001
name: viewReport
title: View the report of an activity or a course
actor: Teacher
package: Reading
status: draft
origin: code
sourceOfTruth: code
requirement: RF-001
includes:
extends:
entryPoints:
interface: screens
---

# UC-001 View the report of an activity or a course

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/viewReport/README.md) | [Design](../../../design/use-cases/viewReport/README.md) | [Implementation](../../../implementation/use-cases/viewReport/README.md) | [Tests](../../../implementation/use-cases/viewReport/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Teacher |
| Package | Reading the report |
| Goal | Know what Autograder decided for each student, and who is waiting. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-001 |
| Domain entities | ReportRow, Scope, Status, GroupAccess, Capability, GraderCandidate |

## Context

The menu of the activity and the reports of the course have the link **Autograder report**.

How it is done: [Read the report of an activity](page:guides/teachers/activity-report).

## Preconditions

- The teacher has `report/autograder:view` in the activity, or `report/autograder:viewcourse` in the course.
- Autograder is on in the activity, or in one of the course.

## Postconditions

- Success: The table shows the students whom the teacher can see.
- Failure: The page does not open.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Opens **Autograder report**. | Checks the capability of the level. |
| 2 |  | Reads the first 12 rows, of the groups that the teacher can see. |
| 3 |  | Shows each student with the status, the date, the grade and the grader. |
| 4 | Opens the details of a row. | Explains the date, the provisional grade or what went wrong. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 1 | The teacher does not have the capability. | Refuses the page. | Step 0 |
| A2 | 2 | The teacher is in no group of an activity with separate groups. | Shows no student of that activity. | Step 0 |
| A3 | 3 | Nobody could sign the grade of a pending student. | Marks the details of the row as a problem. | Step 4 |
| A4 | 3 | The teacher cannot see the failures. | Shows the failed students as not autograded. | Step 4 |

## Business rules

| ID | Rule |
| --- | --- |
| RN-001 | There is one row for each student and activity with Autograder on. A student with no decision appears as not submitted. |
| RN-003 | Only those with `report/autograder:viewfailed` see the failures and their reasons. The others see those students as not autograded. |
| RN-004 | In an activity with separate groups, a teacher sees only the students of the groups they can see. |
| RN-005 | A pending row shows the grade that the student would receive now and the teacher who would sign it. That of a forum is its whole forum grade, not that of its ratings. |
| RN-006 | The plugin only reads: it never grades, and never changes a decision. |
| RN-007 | A student who cannot open the activity because of its access restrictions is not listed as not submitted. |
| RN-009 | A list shows 12 rows a page, and offers 24, 48, 96 and all. All is up to 1,000 rows in the report and 2,000 in the graders page. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
