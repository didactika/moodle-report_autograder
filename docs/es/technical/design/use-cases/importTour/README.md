---
id: UC-006
name: importTour
title: Importar el recorrido guiado
status: draft
origin: code
sourceOfTruth: code
---

# UC-006 Importar el recorrido guiado — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/importTour/README.md) | [Análisis](../../../analysis/use-cases/importTour/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/importTour/README.md) | [Pruebas](../../../implementation/use-cases/importTour/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/importTour/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `xmldb_report_autograder_install` | función | `db/install.php:31` |
| `xmldb_report_autograder_upgrade` | función | `db/upgrade.php:32` |
| `report_autograder_import_tours` | función | `lib.php:97` |
| `import_tours` | tarea | `classes/task/import_tours.php:27` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `report_autograder_import_tours()` | `tours/report.json` | el número de recorridos añadidos | ninguno |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| `tool_usertours_tours`, `tool_usertours_steps` | creación, a través de los recorridos de usuario de Moodle |
| `task_adhoc` | creación en A2 |
