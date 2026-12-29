---
id: UC-002
name: viewSiteReport
title: Ver el informe del sitio
status: draft
origin: code
sourceOfTruth: code
---

# UC-002 Ver el informe del sitio — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/viewSiteReport/README.md) | [Análisis](../../../analysis/use-cases/viewSiteReport/README.md) | [Diseño](../../../design/use-cases/viewSiteReport/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/viewSiteReport/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/viewSiteReport/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `index.php` | página | `index.php:72` | sí |
| `settings.php` | enlace de los informes del sitio | `settings.php:38` | sí |
| `get_report::needs_a_filter` | método | `classes/external/get_report.php:209` | sí |
| `filters::narrows_anything` | método | `classes/local/query/filters.php:250` | sí |
| `report_query::filtered_scope` | método | `classes/local/query/report_query.php:279` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| El informe del sitio espera un filtro | flujo principal, A1, RN-002 | `tests/external/get_report_test.php:193` | pasa |
| Los informes del curso y del sitio también responden | flujo principal | `tests/external/get_report_test.php:175` | pasa |
| El informe del sitio abarca todos los cursos | flujo principal | `tests/local/report_query_test.php:156` | pasa |
| Las columnas añadidas aparecen solo donde aportan algo | flujo principal, step 3 | `tests/page_test.php:111` | pasa |
| Sin prueba automática | A2 |  | sin ejecutar |
