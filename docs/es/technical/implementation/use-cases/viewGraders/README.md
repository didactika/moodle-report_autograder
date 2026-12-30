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
| `graders.php` | página | `graders.php:109` | sí |
| `report_autograder/graders` | plantilla | `@templates/graders.mustache` | sí |
| `grader_list::overview` | método | `classes/local/page/grader_list.php:251` | sí |
| `grader_list::students_of` | método | `classes/local/page/grader_list.php:129` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Solo cuentan las matrículas vigentes | flujo principal | `tests/local/grader_list_test.php:34` | pasa |
| La lista respeta los roles elegidos a mano | flujo principal | `tests/local/grader_list_test.php:68` | pasa |
| La lista de estudiantes dice el intervalo que muestra | flujo principal, step 2 | `tests/local/grader_list_test.php:125` | pasa |
| Un tamaño de página que no se ofrece pasa al predeterminado | RN-009 | `tests/local/grader_list_test.php:165` | pasa |
| Sin prueba automática | A1, A2, A3 |  | sin ejecutar |
