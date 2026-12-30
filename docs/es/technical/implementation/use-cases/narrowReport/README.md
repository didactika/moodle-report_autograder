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
| `StatusMenu` | componente de React | `js/esm/src/components/Filters.tsx:30` | sí |
| `filters::from_request` | método | `classes/local/query/filters.php:63` | sí |
| `search_filter_options::execute` | servicio web | `classes/external/search_filter_options.php:109` | sí |
| `report_query::apply_filters` | método | `classes/local/query/report_query.php:501` | sí |
| `report_query::status_counts` | método | `classes/local/query/report_query.php:77` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| La búsqueda acota la tabla al escribir el nombre | flujo principal, step 1 | `tests/behat/report.feature:45` | pasa |
| Un estado se elige y se quita | flujo principal, step 3 | `tests/behat/report.feature:53` | pasa |
| Se cuentan los estudiantes de cada estado | RN-008 | `tests/external/get_report_test.php:105` | pasa |
| El servicio respeta los filtros | flujo principal | `tests/external/get_report_test.php:278` | pasa |
| La búsqueda de actividades encuentra un nombre | A1 | `tests/page_test.php:195` | pasa |
| La búsqueda de todos los cursos es solo para el informe del sitio | A1 | `tests/external/search_filter_options_test.php:36` | pasa |
| El filtro de estado sigue lo que ve el lector | RN-003 | `tests/local/report_query_test.php:327` | pasa |
| Los días son los de la zona horaria del lector | RN-010 | `tests/local/report_query_test.php:424` | pasa |
| Elegir un grupo acota la tabla | RN-004 | `tests/local/group_access_test.php:223` | pasa |
| El número de cada estado es el de las filas que muestra su filtro | RN-003, RN-008 | `tests/external/get_report_test.php:140` | pasa |
| Sin prueba automática | A2, A3 |  | sin ejecutar |
