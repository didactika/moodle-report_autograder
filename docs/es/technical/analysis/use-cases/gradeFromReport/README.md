---
id: UC-005
name: gradeFromReport
title: Calificar a un estudiante desde el informe
status: draft
origin: code
sourceOfTruth: code
---

# UC-005 Calificar a un estudiante desde el informe — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/gradeFromReport/README.md) | **Análisis** | [Diseño](../../../design/use-cases/gradeFromReport/README.md) | [Implementación](../../../implementation/use-cases/gradeFromReport/README.md) | [Pruebas](../../../implementation/use-cases/gradeFromReport/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/gradeFromReport/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| GradeFromReportView | frontera | La página que usa el actor. |
| GradeFromReportController | control | Sabe cómo abrir la pantalla de calificación de cada tipo de actividad. |
| Nivel del informe | entidad | Lo que abarca el informe: una actividad, un curso o el sitio. |
| Fila del informe | entidad | Un estudiante en una actividad con Autograder activado, tal como lo ve el lector. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | `openGrading` para el foro. |
| A2 | `canGrade` devuelve falso. |

## Colaboración

![Colaboración](./collaboration.svg)
