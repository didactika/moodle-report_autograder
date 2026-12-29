---
id: UC-004
name: narrowReport
title: Acotar el informe
status: draft
origin: code
sourceOfTruth: code
---

# UC-004 Acotar el informe — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/narrowReport/README.md) | **Análisis** | [Diseño](../../../design/use-cases/narrowReport/README.md) | [Implementación](../../../implementation/use-cases/narrowReport/README.md) | [Pruebas](../../../implementation/use-cases/narrowReport/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/narrowReport/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| NarrowReportView | frontera | La página que usa el actor. |
| FilterController | control | Lee los filtros y busca sus opciones. |
| ReportRowController | control | Lee una página de filas y prepara lo que muestra cada una. |
| Nivel del informe | entidad | Lo que abarca el informe: una actividad, un curso o el sitio. |
| Fila del informe | entidad | Un estudiante en una actividad con Autograder activado, tal como lo ve el lector. |
| Estado de la fila | entidad | Lo que dice la fila del estudiante: pendiente, autocalificado, calificado por un docente, con error, no autocalificado o sin entregar. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | `searchOptions` los devuelve. |
| A2 | La vista arregla el periodo antes de pedir. |
| A3 | `listRows` no devuelve filas. |

## Colaboración

![Colaboración](./collaboration.svg)
