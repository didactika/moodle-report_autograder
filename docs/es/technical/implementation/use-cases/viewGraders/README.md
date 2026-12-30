---
id: UC-003
name: viewGraders
title: Ver quién podría calificar en cada curso
status: draft
origin: code
sourceOfTruth: code
---

# UC-003 Ver quién podría calificar en cada curso — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/viewGraders/README.md) | [Análisis](../../../analysis/use-cases/viewGraders/README.md) | [Diseño](../../../design/use-cases/viewGraders/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/viewGraders/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/viewGraders/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `graders.php` | página | `graders.php:43` | sí |
| `Graders` | componente de React | `js/esm/src/Graders.tsx:328` | sí |
| `get_graders_overview::execute` | servicio web | `classes/external/get_graders_overview.php:59` | sí |
| `get_graders::execute` | servicio web | `classes/external/get_graders.php:67` | sí |
| `grader_list::overview` | método | `classes/local/page/grader_list.php:251` | sí |
| `grader_list::students_of` | método | `classes/local/page/grader_list.php:129` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| El resumen dice qué cursos fallarían | flujo principal, A1, RN-012 | `tests/local/grader_list_test.php:222` | pasa |
| Hace falta la capacidad del curso | A2 | `tests/external/get_graders_test.php:72` | pasa |
| El filtro deja a los estudiantes que nadie calificaría | flujo principal, step 3 | `tests/local/grader_list_test.php:201` | pasa |
| La página nombra a quienes podrían calificar un curso | flujo principal, step 2 | `tests/behat/report.feature:72` | pasa |
| Solo cuentan las matrículas vigentes | flujo principal | `tests/local/grader_list_test.php:34` | pasa |
| La lista respeta los roles elegidos a mano | flujo principal | `tests/local/grader_list_test.php:68` | pasa |
| La lista de estudiantes dice el intervalo que muestra | flujo principal, step 2 | `tests/local/grader_list_test.php:125` | pasa |
| Un tamaño de página que no se ofrece pasa al predeterminado | RN-009 | `tests/local/grader_list_test.php:165` | pasa |
| Sin prueba automática | A3 |  | sin ejecutar |
