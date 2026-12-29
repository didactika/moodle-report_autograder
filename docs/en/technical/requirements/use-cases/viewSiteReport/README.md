---
id: UC-002
name: viewSiteReport
title: View the report of the site
actor: Administrator
package: Reading
status: draft
origin: code
sourceOfTruth: code
requirement: RF-002
includes:
extends:
entryPoints:
interface: screens
---

# UC-002 View the report of the site

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | **Requirements** | [Analysis](../../../analysis/use-cases/viewSiteReport/README.md) | [Design](../../../design/use-cases/viewSiteReport/README.md) | [Implementation](../../../implementation/use-cases/viewSiteReport/README.md) | [Tests](../../../implementation/use-cases/viewSiteReport/README.md#tests) |

## Use-case information

| Field | Value |
| --- | --- |
| Actor | Administrator |
| Package | Reading the report |
| Goal | Check any course of the site from one place. |
| Type | Primary, essential |
| Level | User goal |
| Requirement | RF-002 |
| Domain entities | ReportRow, Scope, Filter, Status, Capability |

## Context

The reports of the site administration have **Grading report**.

How it is done: [Check the grading of the site](page:guides/administrators/site-report).

## Preconditions

- The administrator has `report/autograder:viewsite`.

## Postconditions

- Success: The table shows the rows of the course or the activity, with a column for each.
- Failure: The report asks for a course or an activity.

## Main flow

| Step | Actor | System |
| --- | --- | --- |
| 1 | Opens **Grading report** in the reports of the site. | Checks the capability and shows the filters, without rows. |
| 2 | Chooses a course. | Reads the first 12 rows of the course. |
| 3 |  | Shows them with the course and the activity of each. |

## Alternative flows

| ID | Starts at step | Condition | Behaviour | Ends |
| --- | --- | --- | --- | --- |
| A1 | 2 | The administrator uses other filters, but no course or activity. | Says that one is needed and reads nothing. | Step 2 |
| A2 | 2 | The administrator chooses an activity without a course. | Reads the rows of that activity. | Step 3 |

## Business rules

| ID | Rule |
| --- | --- |
| RN-002 | The site report shows rows only when a course or an activity is chosen, so it never asks about every enrolment of the site at once. |
| RN-003 | Only those with `report/autograder:viewfailed` see the failures and their reasons. The others see those students as not autograded. |
| RN-006 | The plugin only reads: it never grades, and never changes a decision. |
| RN-009 | A list shows 12 rows a page, and offers 24, 48, 96 and all. All is up to 1,000 rows in the report and 2,000 in the graders page. |

## Specification

Behaviour source of truth: [specification.puml](./specification.puml)

![Specification](./specification.svg)

## Wireframes

![Wireframes](./wireframes.svg)
