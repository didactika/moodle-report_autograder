---
id: UC-003
name: viewGraders
title: View who could grade each course
status: draft
origin: code
sourceOfTruth: code
---

# UC-003 View who could grade each course — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/viewGraders/README.md) | [Analysis](../../../analysis/use-cases/viewGraders/README.md) | [Design](../../../design/use-cases/viewGraders/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/viewGraders/README.md#tests) |

Design: [README](../../../design/use-cases/viewGraders/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `graders.php` | page | `graders.php:43` | yes |
| `Graders` | React component | `js/esm/src/Graders.tsx:328` | yes |
| `get_graders_overview::execute` | web service | `classes/external/get_graders_overview.php:59` | yes |
| `get_graders::execute` | web service | `classes/external/get_graders.php:67` | yes |
| `grader_list::overview` | method | `classes/local/page/grader_list.php:251` | yes |
| `grader_list::students_of` | method | `classes/local/page/grader_list.php:129` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| The overview says which courses would fail | main flow, A1, RN-012 | `tests/local/grader_list_test.php:222` | passing |
| The capability of the course is needed | A2 | `tests/external/get_graders_test.php:72` | passing |
| The filter keeps the students that nobody would grade | main flow, step 3 | `tests/local/grader_list_test.php:201` | passing |
| The page names who could grade a course | main flow, step 2 | `tests/behat/report.feature:72` | passing |
| Only current enrolments count | main flow | `tests/local/grader_list_test.php:34` | passing |
| The list honours the roles chosen by hand | main flow | `tests/local/grader_list_test.php:68` | passing |
| The list of students says the range it shows | main flow, step 2 | `tests/local/grader_list_test.php:125` | passing |
| A page size that is not offered becomes the default | RN-009 | `tests/local/grader_list_test.php:165` | passing |
| No automated test | A3 |  | not run |
