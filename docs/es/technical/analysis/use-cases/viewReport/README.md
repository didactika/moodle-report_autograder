---
id: UC-001
name: viewReport
title: Ver el informe de una actividad o de un curso
status: draft
origin: code
sourceOfTruth: code
---

# UC-001 Ver el informe de una actividad o de un curso — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/viewReport/README.md) | **Análisis** | [Diseño](../../../design/use-cases/viewReport/README.md) | [Implementación](../../../implementation/use-cases/viewReport/README.md) | [Pruebas](../../../implementation/use-cases/viewReport/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/viewReport/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| ViewReportView | frontera | La página que usa el actor. |
| ScopeController | control | Conoce el nivel del informe y pide su capacidad. |
| ReportRowController | control | Lee una página de filas y prepara lo que muestra cada una. |
| Capacidad de lectura | entidad | El permiso para leer un nivel del informe, o para ver los fallos. |
| Grupos visibles | entidad | Los grupos cuyos estudiantes puede ver el lector en una actividad. |
| Fila del informe | entidad | Un estudiante en una actividad con Autograder activado, tal como lo ve el lector. |
| Estado de la fila | entidad | Lo que dice la fila del estudiante: pendiente, autocalificado, calificado por un docente, con error, no autocalificado o sin entregar. |
| Calificador posible | entidad | Un docente que podría firmar las calificaciones de un curso, o el calificador de reserva del sitio. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | `checkAccess` lanza un error. |
| A2 | `findVisible` no devuelve ningún grupo. |
| A3 | `findFor` no devuelve a nadie. |
| A4 | `translateDecision` oculta el fallo. |

## Colaboración

![Colaboración](./collaboration.svg)
