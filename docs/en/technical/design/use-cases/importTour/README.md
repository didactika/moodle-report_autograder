---
id: UC-006
name: importTour
title: Import the guided tour
status: draft
origin: code
sourceOfTruth: code
---

# UC-006 Import the guided tour — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/importTour/README.md) | [Analysis](../../../analysis/use-cases/importTour/README.md) | **Design** | [Implementation](../../../implementation/use-cases/importTour/README.md) | [Tests](../../../implementation/use-cases/importTour/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/importTour/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `xmldb_report_autograder_install` | function | `db/install.php:31` |
| `xmldb_report_autograder_upgrade` | function | `db/upgrade.php:32` |
| `report_autograder_import_tours` | function | `lib.php:97` |
| `import_tours` | task | `classes/task/import_tours.php:27` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `report_autograder_import_tours()` | `tours/report.json` | the number of tours added | none |

## Data touched

| Table or entity | Operation |
| --- | --- |
| `tool_usertours_tours`, `tool_usertours_steps` | create, through the user tours of Moodle |
| `task_adhoc` | create in A2 |
