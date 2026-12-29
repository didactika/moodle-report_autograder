---
id: UC-003
name: viewGraders
title: Ver quién podría calificar en cada curso
status: draft
origin: code
sourceOfTruth: code
---

# UC-003 Ver quién podría calificar en cada curso — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/viewGraders/README.md) | **Análisis** | [Diseño](../../../design/use-cases/viewGraders/README.md) | [Implementación](../../../implementation/use-cases/viewGraders/README.md) | [Pruebas](../../../implementation/use-cases/viewGraders/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/viewGraders/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| ViewGradersView | frontera | La página que usa el actor. |
| GraderCandidateController | control | Dice quién podría firmar en un curso y para un estudiante. |
| ScopeController | control | Conoce el nivel del informe y pide su capacidad. |
| Calificador posible | entidad | Un docente que podría firmar las calificaciones de un curso, o el calificador de reserva del sitio. |
| Capacidad de lectura | entidad | El permiso para leer un nivel del informe, o para ver los fallos. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | `listCourses` da el estado. |
| A2 | `checkAccess` lanza un error. |
| A3 | `findForStudents` no devuelve nada. |

## Colaboración

![Colaboración](./collaboration.svg)
