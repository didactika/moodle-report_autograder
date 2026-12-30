---
id: UC-001
name: viewReport
title: Ver el informe de una actividad o de un curso
status: draft
origin: code
sourceOfTruth: code
---

# UC-001 Ver el informe de una actividad o de un curso — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/viewReport/README.md) | [Análisis](../../../analysis/use-cases/viewReport/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/viewReport/README.md) | [Pruebas](../../../implementation/use-cases/viewReport/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/viewReport/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `index.php` | página | `index.php:72` |
| `Report` | componente de React | `js/esm/src/Report.tsx:59` |
| `get_report::execute` | servicio web | `classes/external/get_report.php:99` |
| `report_query::rows` | método | `classes/local/query/report_query.php:106` |
| `group_access::for_scope` | método | `classes/local/groups/group_access.php:100` |
| `row_formatter::format_all` | método | `classes/local/format/row_formatter.php:43` |
| `provisional_grade::for_row` | método | `classes/local/format/provisional_grade.php:46` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `report_autograder_get_report` | `cmid`, `courseid`, `filters`, `sortcolumn`, `sortdir`, `page`, `limit`, `withtotal` | `data`, `totalrecords`, `statuscounts`, `needsfilter` | falta la capacidad del nivel |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| `local_autograder_config`, `local_autograder_decision` | lectura |
| `user`, `user_enrolments`, `role_assignments`, `groups_members` | lectura |
| `grade_items`, `grade_grades` | lectura |
