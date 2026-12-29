---
id: UC-005
name: gradeFromReport
title: Grade a student from the report
status: draft
origin: code
sourceOfTruth: code
---

# UC-005 Grade a student from the report — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/gradeFromReport/README.md) | [Analysis](../../../analysis/use-cases/gradeFromReport/README.md) | **Design** | [Implementation](../../../implementation/use-cases/gradeFromReport/README.md) | [Tests](../../../implementation/use-cases/gradeFromReport/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/gradeFromReport/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `row_formatter::add_grading_action` | method | `classes/local/format/row_formatter.php:250` |
| `grader_ui::can_use_assign_grader` | method | `classes/local/page/grader_ui.php:94` |
| `grader_ui::get_forum_grade_context` | method | `classes/local/page/grader_ui.php:52` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `grader_ui::can_use_assign_grader(cm_info)` | the activity | boolean | none |
| `grader_ui::get_forum_grade_context(stdClass, cm_info, stdClass)` | course, activity, teacher | the data that the forum needs, or nothing | none |

## Data touched

| Table or entity | Operation |
| --- | --- |
| `course_modules`, `forum` | read |
