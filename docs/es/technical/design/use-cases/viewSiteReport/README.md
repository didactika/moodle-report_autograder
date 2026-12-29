---
id: UC-002
name: viewSiteReport
title: Ver el informe del sitio
status: draft
origin: code
sourceOfTruth: code
---

# UC-002 Ver el informe del sitio — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/viewSiteReport/README.md) | [Análisis](../../../analysis/use-cases/viewSiteReport/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/viewSiteReport/README.md) | [Pruebas](../../../implementation/use-cases/viewSiteReport/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/viewSiteReport/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `index.php` | página | `index.php:77` |
| `settings.php` | enlace de los informes del sitio | `settings.php:38` |
| `get_report::needs_a_filter` | método | `classes/external/get_report.php:213` |
| `filters::narrows_anything` | método | `classes/local/query/filters.php:250` |
| `report_query::filtered_scope` | método | `classes/local/query/report_query.php:279` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `report_autograder_get_report` | `cmid` = 0, `courseid` = 0, `filters` | `needsfilter` verdadero sin filas, o las filas | falta `report/autograder:viewsite` |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| `local_autograder_config`, `local_autograder_decision` | lectura |
| `course`, `course_modules`, `user`, `grade_grades` | lectura |
