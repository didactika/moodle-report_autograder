---
id: UC-003
name: viewGraders
title: Ver quién podría calificar en cada curso
status: draft
origin: code
sourceOfTruth: code
---

# UC-003 Ver quién podría calificar en cada curso — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/viewGraders/README.md) | [Análisis](../../../analysis/use-cases/viewGraders/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/viewGraders/README.md) | [Pruebas](../../../implementation/use-cases/viewGraders/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/viewGraders/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `graders.php` | página | `graders.php:43` |
| `Graders` | componente de React | `js/esm/src/Graders.tsx:328` |
| `get_graders_overview::execute` | servicio web | `classes/external/get_graders_overview.php:59` |
| `get_graders::execute` | servicio web | `classes/external/get_graders.php:67` |
| `grader_list::overview` | método | `classes/local/page/grader_list.php:251` |
| `grader_list::students_of` | método | `classes/local/page/grader_list.php:129` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `report_autograder_get_graders_overview` | `search`, `page`, `perpage` | cursos con su estado | falta `report/autograder:viewsite` |
| `report_autograder_get_graders` | `courseid`, `students`, `page`, `perpage`, `search`, `filter` | calificadores y estudiantes | falta `report/autograder:viewcourse` |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| `local_autograder_config`, `course` | lectura |
| `user`, `user_enrolments`, `role_assignments` | lectura |
