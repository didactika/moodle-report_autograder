---
id: UC-003
name: viewGraders
title: View who could grade each course
status: draft
origin: code
sourceOfTruth: code
---

# UC-003 View who could grade each course — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/viewGraders/README.md) | [Analysis](../../../analysis/use-cases/viewGraders/README.md) | **Design** | [Implementation](../../../implementation/use-cases/viewGraders/README.md) | [Tests](../../../implementation/use-cases/viewGraders/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/viewGraders/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `graders.php` | page | `graders.php:109` |
| `report_autograder/graders` | template | `@templates/graders.mustache` |
| `grader_list::overview` | method | `classes/local/page/grader_list.php:251` |
| `grader_list::students_of` | method | `classes/local/page/grader_list.php:129` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `graders.php` | `courseid`, `search`, `filter`, `page`, `perpage` | the page | `report/autograder:viewsite` or `report/autograder:viewcourse` is missing |

## Data touched

| Table or entity | Operation |
| --- | --- |
| `local_autograder_config`, `course` | read |
| `user`, `user_enrolments`, `role_assignments` | read |
