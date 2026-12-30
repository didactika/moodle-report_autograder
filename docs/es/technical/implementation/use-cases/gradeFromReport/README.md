---
id: UC-005
name: gradeFromReport
title: Calificar a un estudiante desde el informe
status: draft
origin: code
sourceOfTruth: code
---

# UC-005 Calificar a un estudiante desde el informe — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/gradeFromReport/README.md) | [Análisis](../../../analysis/use-cases/gradeFromReport/README.md) | [Diseño](../../../design/use-cases/gradeFromReport/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/gradeFromReport/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/gradeFromReport/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `row_formatter::add_grading_action` | método | `classes/local/format/row_formatter.php:251` | sí |
| `grader_ui::can_use_assign_grader` | método | `classes/local/page/grader_ui.php:94` | sí |
| `grader_ui::get_forum_grade_context` | método | `classes/local/page/grader_ui.php:52` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Cada fila de una tarea enlaza con su calificador | flujo principal | `tests/external/get_report_test.php:190` | pasa |
| Las filas de un foro ofrecen su calificador | A1 | `tests/external/get_report_test.php:239` | pasa |
| Quien no puede calificar no recibe el enlace | A2 | `tests/external/get_report_test.php:206` | pasa |
| El informe del curso no tiene enlaces para calificar | A2 | `tests/external/get_report_test.php:226` | pasa |
