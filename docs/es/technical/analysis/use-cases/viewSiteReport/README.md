---
id: UC-002
name: viewSiteReport
title: Ver el informe del sitio
status: draft
origin: code
sourceOfTruth: code
---

# UC-002 Ver el informe del sitio — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/viewSiteReport/README.md) | **Análisis** | [Diseño](../../../design/use-cases/viewSiteReport/README.md) | [Implementación](../../../implementation/use-cases/viewSiteReport/README.md) | [Pruebas](../../../implementation/use-cases/viewSiteReport/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/viewSiteReport/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| ViewSiteReportView | frontera | La página que usa el actor. |
| ScopeController | control | Conoce el nivel del informe y pide su capacidad. |
| FilterController | control | Lee los filtros y busca sus opciones. |
| ReportRowController | control | Lee una página de filas y prepara lo que muestra cada una. |
| Capacidad de lectura | entidad | El permiso para leer un nivel del informe, o para ver los fallos. |
| Filtro del informe | entidad | Algo que acota las filas: un nombre, un periodo, estados, un curso, una actividad o un grupo. |
| Fila del informe | entidad | Un estudiante en una actividad con Autograder activado, tal como lo ve el lector. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | `needsCourse` devuelve verdadero. |
| A2 | `listRows` con la actividad. |

## Colaboración

![Colaboración](./collaboration.svg)
