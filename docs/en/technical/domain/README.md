---
id: DOM
status: draft
origin: code
sourceOfTruth: code
---

# Domain model

## Purpose

Autograder decides and grades; this plugin shows what it decided. The model names what a reader sees: one row for each student and activity, the level at which it is read and the status of the row. The words are in the [glossary](./glossary.md).

## Hierarchy of entities

The vertical position of an entity expresses its importance to the project objective. It is not UML inheritance or composition.

| Level | Meaning | Entities | Why they are here |
| --- | --- | --- | --- |
| 1 | Core: the project cannot exist without them | ReportRow | The plugin exists to show the status, the date, the grade and the grader of a student in an activity. |
| 2 | Structural: depend directly on the core | Scope, Status | A row belongs to a level of reading and has a status. |
| 3 | Detail: qualify or specialize level 2 | Filter, GroupAccess, GraderCandidate | They narrow what a reader sees, or name who would grade. |
| 4 | Support: catalogues, audit, configuration | Capability, GuidedTour | They decide who reads each level and present the page. |

## Diagrams

![Domain model](./domain-model.svg)

![Simplified domain model](./domain-model-simple.svg)

## Entity dictionary

| Entity | Level | Definition | Key attributes | Omitted attributes and why |
| --- | --- | --- | --- | --- |
| ReportRow | 1 | One student in one activity with Autograder on, as the reader sees it. | date, grade, grader, groups | It is not saved: it comes from the decisions of Autograder and from the gradebook. |
| Scope | 2 | What the report covers: an activity, a course or the site. | level, activity, course | It is not saved: it comes from the address of the page. |
| Status | 2 | What the row says of the student: pending, autograded, graded by a teacher, failed, not autograded or not submitted. | the status | None. |
| Filter | 3 | Something that narrows the rows: a name, a period, statuses, a course, an activity or a group. | name, value | It is not saved: it travels with each request. |
| GroupAccess | 3 | The groups whose students the reader can see in an activity. | groups | It follows the group mode of Moodle and is not saved. |
| GraderCandidate | 3 | A teacher who could sign the grades of a course, or the fallback grader of the site. | Moodle user | Autograder works it out; it is not saved. |
| Capability | 4 | The permission to read a level of the report, or to see the failures. | name | It belongs to the roles of Moodle. |
| GuidedTour | 4 | The seven steps that present the report the first time it is opened. | name, steps | It is a user tour of Moodle, not a table of the plugin. |

## Business rules

| ID | Rule | Entities | Source |
| --- | --- | --- | --- |
| RN-001 | There is one row for each student and activity with Autograder on. A student with no decision appears as not submitted. | ReportRow, Status | `classes/local/query/report_query.php:106`, `classes/local/format/status.php:64` |
| RN-002 | The site report shows rows only when a course or an activity is chosen, so it never asks about every enrolment of the site at once. | Scope, Filter | `classes/local/query/filters.php:250`, `classes/external/get_report.php:213` |
| RN-003 | Only those with `report/autograder:viewfailed` see the failures and their reasons. The others see those students as not autograded. | Status, Capability | `classes/local/format/status.php:64`, `classes/local/query/scope.php:169` |
| RN-004 | In an activity with separate groups, a teacher sees only the students of the groups they can see. | GroupAccess, ReportRow | `classes/local/groups/group_access.php:100`, `classes/local/query/report_query.php:443` |
| RN-005 | A pending row shows the grade that the student would receive now and the teacher who would sign it. That of a forum is its whole forum grade, not that of its ratings. | ReportRow, GraderCandidate | `classes/local/format/provisional_grade.php:46`, `classes/local/format/row_formatter.php:230` |
| RN-006 | The plugin only reads: it never grades, and never changes a decision. | ReportRow | `db/services.php:28` |
| RN-007 | A student who cannot open the activity because of its access restrictions is not listed as not submitted. | ReportRow, Scope | `classes/local/availability/availability_access.php:72`, `classes/local/query/report_query.php:312` |
| RN-008 | The number of students of each status takes in every other filter, but not the status. It is the number of rows that the filter of that status lists. | Filter, Status | `classes/local/query/report_query.php:77` |
| RN-009 | A list shows 12 rows a page, and offers 24, 48, 96 and all. All is up to 1,000 rows in the report and 2,000 in the graders page. | Filter | `classes/external/get_report.php:227`, `classes/local/page/grader_list.php:232` |
| RN-010 | The days of a period are those of the time zone of the reader. | Filter | `classes/local/query/filters.php:128` |
| RN-011 | The guided tour is added once. If the site already has it, changed or not, it stays as it is. | GuidedTour | `lib.php:97` |
| RN-012 | Each course of the graders page has one state: a teacher can sign, only the fallback grader can, or nobody can. | GraderCandidate | `classes/local/page/grader_list.php:251` |

## Life cycles

![Status of a row](./entity-states/entity-states.svg)
