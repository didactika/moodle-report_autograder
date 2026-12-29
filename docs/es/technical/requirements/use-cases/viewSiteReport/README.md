---
id: UC-002
name: viewSiteReport
title: Ver el informe del sitio
actor: Administrator
package: Reading
status: draft
origin: code
sourceOfTruth: code
requirement: RF-002
includes:
extends:
entryPoints:
interface: screens
---

# UC-002 Ver el informe del sitio

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/viewSiteReport/README.md) | [Diseño](../../../design/use-cases/viewSiteReport/README.md) | [Implementación](../../../implementation/use-cases/viewSiteReport/README.md) | [Pruebas](../../../implementation/use-cases/viewSiteReport/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Administrador |
| Paquete | Lectura del informe |
| Objetivo | Revisar cualquier curso del sitio desde un solo lugar. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-002 |
| Entidades del dominio | Fila del informe, Nivel del informe, Filtro del informe, Estado de la fila, Capacidad de lectura |

## Contexto

Los informes de la administración del sitio tienen **Informe de calificación**.

Cómo se hace: [Revisar la calificación del sitio](page:guides/administrators/site-report).

## Precondiciones

- El administrador tiene `report/autograder:viewsite`.

## Postcondiciones

- Éxito: La tabla muestra las filas del curso o de la actividad, con una columna para cada uno.
- Fallo: El informe pide un curso o una actividad.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Abre **Informe de calificación** en los informes del sitio. | Comprueba la capacidad y muestra los filtros, sin filas. |
| 2 | Elige un curso. | Lee las 12 primeras filas del curso. |
| 3 |  | Las muestra con el curso y la actividad de cada una. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 2 | El administrador usa otros filtros, pero ni curso ni actividad. | Dice que hace falta uno y no lee nada. | Paso 2 |
| A2 | 2 | El administrador elige una actividad sin elegir curso. | Lee las filas de esa actividad. | Paso 3 |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-002 | El informe del sitio muestra filas solo cuando se elige un curso o una actividad, de modo que nunca pregunta por todas las matrículas del sitio a la vez. |
| RN-003 | Solo quien tiene `report/autograder:viewfailed` ve los fallos y sus motivos. Los demás ven a esos estudiantes como no autocalificados. |
| RN-006 | El plugin solo lee: nunca califica y nunca cambia una decisión. |
| RN-009 | Una lista muestra 12 filas por página, y ofrece 24, 48, 96 y todas. Todas son hasta 1000 filas en el informe y 2000 en la página de calificadores. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)

## Prototipos

![Prototipos](./wireframes.svg)
