---
id: UC-004
name: narrowReport
title: Acotar el informe
status: draft
origin: code
sourceOfTruth: code
---

# UC-004 Acotar el informe — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/narrowReport/README.md) | [Análisis](../../../analysis/use-cases/narrowReport/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/narrowReport/README.md) | [Pruebas](../../../implementation/use-cases/narrowReport/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/narrowReport/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `StatusMenu` | componente de React | `js/esm/src/components/Filters.tsx:30` |
| `filters::from_request` | método | `classes/local/query/filters.php:63` |
| `search_filter_options::execute` | servicio web | `classes/external/search_filter_options.php:109` |
| `report_query::apply_filters` | método | `classes/local/query/report_query.php:501` |
| `report_query::status_counts` | método | `classes/local/query/report_query.php:77` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `report_autograder_search_filter_options` | `type` (`course`, `activity`, `anycourse`), `query`, `cmid`, `courseid`, `filtercourseid` | 30 opciones como mucho | falta la capacidad del nivel |
| `report_autograder_get_report` | `filters`: `searchname`, `grading_date_from`, `grading_date_to`, `status`, `courseid`, `cmid`, `groupid` | `data`, `totalrecords`, `statuscounts` | falta la capacidad del nivel |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| `local_autograder_config`, `local_autograder_decision` | lectura |
| `course`, `course_modules`, `user`, `groups_members` | lectura |
