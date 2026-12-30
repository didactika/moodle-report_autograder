---
id: UC-005
name: gradeFromReport
title: Grade a student from the report
status: draft
origin: code
sourceOfTruth: code
---

# UC-005 Grade a student from the report — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/gradeFromReport/README.md) | [Analysis](../../../analysis/use-cases/gradeFromReport/README.md) | [Design](../../../design/use-cases/gradeFromReport/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/gradeFromReport/README.md#tests) |

Design: [README](../../../design/use-cases/gradeFromReport/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `row_formatter::add_grading_action` | method | `classes/local/format/row_formatter.php:250` | yes |
| `grader_ui::can_use_assign_grader` | method | `classes/local/page/grader_ui.php:94` | yes |
| `grader_ui::get_forum_grade_context` | method | `classes/local/page/grader_ui.php:52` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| Each row of an assignment links to its grader | main flow | `tests/external/get_report_test.php:158` | passing |
| The rows of a forum offer its grader | A1 | `tests/external/get_report_test.php:207` | passing |
| Who cannot grade gets no link | A2 | `tests/external/get_report_test.php:174` | passing |
| The course report has no grading links | A2 | `tests/external/get_report_test.php:194` | passing |
