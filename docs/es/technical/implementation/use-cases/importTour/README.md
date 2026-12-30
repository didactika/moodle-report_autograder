---
id: UC-006
name: importTour
title: Importar el recorrido guiado
status: draft
origin: code
sourceOfTruth: code
---

# UC-006 Importar el recorrido guiado — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/importTour/README.md) | [Análisis](../../../analysis/use-cases/importTour/README.md) | [Diseño](../../../design/use-cases/importTour/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/importTour/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/importTour/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `xmldb_report_autograder_install` | función | `db/install.php:31` | sí |
| `xmldb_report_autograder_upgrade` | función | `db/upgrade.php:32` | sí |
| `report_autograder_import_tours` | función | `lib.php:97` | sí |
| `import_tours` | tarea | `classes/task/import_tours.php:27` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| El recorrido se añade una sola vez | flujo principal, A1, RN-011 | `tests/tour_test.php:68` | pasa |
| La definición usa textos que existen y dice a qué apunta | flujo principal | `tests/tour_test.php:40` | pasa |
| Sin prueba automática | A1, A2, A3 |  | sin ejecutar |
