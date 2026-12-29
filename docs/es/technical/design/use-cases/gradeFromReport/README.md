---
id: UC-005
name: gradeFromReport
title: Calificar a un estudiante desde el informe
status: draft
origin: code
sourceOfTruth: code
---

# UC-005 Calificar a un estudiante desde el informe — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/gradeFromReport/README.md) | [Análisis](../../../analysis/use-cases/gradeFromReport/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/gradeFromReport/README.md) | [Pruebas](../../../implementation/use-cases/gradeFromReport/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/gradeFromReport/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `row_formatter::add_grading_action` | método | `classes/local/format/row_formatter.php:251` |
| `grader_ui::can_use_assign_grader` | método | `classes/local/page/grader_ui.php:94` |
| `grader_ui::get_forum_grade_context` | método | `classes/local/page/grader_ui.php:52` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `grader_ui::can_use_assign_grader(cm_info)` | la actividad | booleano | ninguno |
| `grader_ui::get_forum_grade_context(stdClass, cm_info, stdClass)` | curso, actividad, docente | los datos que necesita el foro, o nada | ninguno |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| `course_modules`, `forum` | lectura |
