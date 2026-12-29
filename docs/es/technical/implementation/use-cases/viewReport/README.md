---
id: UC-001
name: viewReport
title: Ver el informe de una actividad o de un curso
status: draft
origin: code
sourceOfTruth: code
---

# UC-001 Ver el informe de una actividad o de un curso — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/viewReport/README.md) | [Análisis](../../../analysis/use-cases/viewReport/README.md) | [Diseño](../../../design/use-cases/viewReport/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/viewReport/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/viewReport/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `index.php` | página | `index.php:72` | sí |
| `Report` | componente de React | `js/esm/src/Report.tsx:59` | sí |
| `get_report::execute` | servicio web | `classes/external/get_report.php:99` | sí |
| `report_query::rows` | método | `classes/local/query/report_query.php:106` | sí |
| `group_access::for_scope` | método | `classes/local/groups/group_access.php:100` | sí |
| `row_formatter::format_all` | método | `classes/local/format/row_formatter.php:43` | sí |
| `provisional_grade::for_row` | método | `classes/local/format/provisional_grade.php:46` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| El informe muestra a cada estudiante con su estado | flujo principal | `tests/behat/report.feature:38` | pasa |
| El informe de una actividad muestra a todos los estudiantes | flujo principal, RN-001 | `tests/local/report_query_test.php:101` | pasa |
| El informe de un curso abarca sus actividades | flujo principal | `tests/local/report_query_test.php:136` | pasa |
| Se rechaza a quien no puede ver el informe | A1 | `tests/external/get_report_test.php:292` | pasa |
| Un docente sin grupo no ve estudiantes | A2, RN-004 | `tests/local/group_access_test.php:191` | pasa |
| Una fila que nadie puede calificar lo dice | A3 | `tests/local/prospective_grader_test.php:100` | pasa |
| Los fallos solo los filtra quien los ve | A4, RN-003 | `tests/local/report_query_test.php:351` | pasa |
| Una fila pendiente nombra al docente que firmará | RN-005 | `tests/local/prospective_grader_test.php:85` | pasa |
| Una actividad restringida muestra solo a los estudiantes que admite | RN-007 | `tests/local/availability_access_test.php:37` | pasa |
| Un foro con dos escalas promete la calificación de todo el foro | RN-005 | `tests/local/provisional_grade_test.php:102` | pasa |
