---
id: UC-006
name: importTour
title: Import the guided tour
status: draft
origin: code
sourceOfTruth: code
---

# UC-006 Import the guided tour — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/importTour/README.md) | [Analysis](../../../analysis/use-cases/importTour/README.md) | [Design](../../../design/use-cases/importTour/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/importTour/README.md#tests) |

Design: [README](../../../design/use-cases/importTour/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `xmldb_report_autograder_install` | function | `db/install.php:31` | yes |
| `xmldb_report_autograder_upgrade` | function | `db/upgrade.php:32` | yes |
| `report_autograder_import_tours` | function | `lib.php:97` | yes |
| `import_tours` | task | `classes/task/import_tours.php:27` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| The tour is added only once | main flow, A1, RN-011 | `tests/tour_test.php:68` | passing |
| The definition uses existing texts and says what it points at | main flow | `tests/tour_test.php:40` | passing |
| No automated test | A1, A2, A3 |  | not run |
