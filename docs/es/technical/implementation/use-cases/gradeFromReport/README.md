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
| `row_formatter::add_grading_action` | método | `classes/local/format/row_formatter.php:250` | sí |
| `grader_ui::can_use_assign_grader` | método | `classes/local/page/grader_ui.php:94` | sí |
| `grader_ui::get_forum_grade_context` | método | `classes/local/page/grader_ui.php:52` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Sin prueba automática | A1, A2 |  | sin ejecutar |
