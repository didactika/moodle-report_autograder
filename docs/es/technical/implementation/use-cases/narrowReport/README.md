---
id: UC-004
name: narrowReport
title: Acotar el informe
status: draft
origin: code
sourceOfTruth: code
---

# UC-004 Acotar el informe — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/narrowReport/README.md) | [Análisis](../../../analysis/use-cases/narrowReport/README.md) | [Diseño](../../../design/use-cases/narrowReport/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/narrowReport/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/narrowReport/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `report_autograder/ui/toolbar` | script | `amd/src/ui/toolbar.js:385` | sí |
| `filters::from_request` | método | `classes/local/query/filters.php:63` | sí |
| `search_filter_options::execute` | servicio web | `classes/external/search_filter_options.php:113` | sí |
| `report_query::apply_filters` | método | `classes/local/query/report_query.php:501` | sí |
| `report_query::status_counts` | método | `classes/local/query/report_query.php:77` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| El servicio respeta los filtros | flujo principal | `tests/external/get_report_test.php:246` | pasa |
| La búsqueda de actividades encuentra un nombre | A1 | `tests/page_test.php:193` | pasa |
| La búsqueda de todos los cursos es solo para el informe del sitio | A1 | `tests/external/search_filter_options_test.php:36` | pasa |
| El filtro de estado sigue lo que ve el lector | RN-003 | `tests/local/report_query_test.php:327` | pasa |
| Los días son los de la zona horaria del lector | RN-010 | `tests/local/report_query_test.php:424` | pasa |
| Elegir un grupo acota la tabla | RN-004 | `tests/local/group_access_test.php:223` | pasa |
| El número de cada estado es el de las filas que muestra su filtro | RN-003, RN-008 | `tests/external/get_report_test.php:108` | pasa |
| Sin prueba automática | A2, A3 |  | sin ejecutar |
