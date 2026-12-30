---
id: UC-004
name: narrowReport
title: Acotar el informe
actor: Teacher, Administrator
package: Reading
status: draft
origin: code
sourceOfTruth: code
requirement: RF-004
includes:
extends:
entryPoints:
interface: screens
---

# UC-004 Acotar el informe

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/narrowReport/README.md) | [Diseño](../../../design/use-cases/narrowReport/README.md) | [Implementación](../../../implementation/use-cases/narrowReport/README.md) | [Pruebas](../../../implementation/use-cases/narrowReport/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Docente, Administrador |
| Paquete | Lectura del informe |
| Objetivo | Encontrar a los estudiantes que importan entre muchos. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-004 |
| Entidades del dominio | Filtro del informe, Fila del informe, Estado de la fila, Grupos visibles, Nivel del informe |

## Contexto

La barra de encima de la tabla tiene una búsqueda y un menú para cada filtro: **Estado**, **Fecha de calificación**, los grupos, la actividad y el curso, según el nivel.

Cómo se hace: [Seguir un curso entero](page:guides/teachers/course-report).

## Precondiciones

- El informe está abierto.

## Postcondiciones

- Éxito: La tabla muestra a los estudiantes que coinciden, con su total.
- Fallo: La tabla conserva las filas que tenía.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Escribe un nombre en **Buscar**, o elige un valor en un menú. | Pide de nuevo la primera página, con el total y el número de estudiantes de cada estado. |
| 2 |  | Muestra las filas y marca los menús en uso. |
| 3 | Quita un menú con su cruz, o todos con **Limpiar todos los filtros**. | Vuelve a mostrar la primera página. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 1 | El filtro es un curso o una actividad. | Ofrece hasta 30 que coinciden con lo escrito, entre los que el lector puede ver. | Paso 1 |
| A2 | 1 | El primer día del periodo es posterior al último. | Mueve el otro extremo al mismo día. | Paso 1 |
| A3 | 2 | Ningún estudiante coincide. | Lo dice y deja los filtros puestos. | Paso 3 |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-002 | El informe del sitio muestra filas solo cuando se elige un curso o una actividad, de modo que nunca pregunta por todas las matrículas del sitio a la vez. |
| RN-003 | Solo quien tiene `report/autograder:viewfailed` ve los fallos y sus motivos. Los demás ven a esos estudiantes como no autocalificados. |
| RN-004 | En una actividad con grupos separados, un docente ve solo a los estudiantes de los grupos que puede ver. |
| RN-008 | El número de estudiantes de cada estado tiene en cuenta todos los demás filtros, pero no el estado. Es el número de filas que muestra el filtro de ese estado. |
| RN-009 | Una lista muestra 12 filas por página, y ofrece 24, 48, 96 y todas. Todas son hasta 1000 filas en el informe y 2000 en la página de calificadores. |
| RN-010 | Los días de un periodo son los de la zona horaria del lector. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)

## Prototipos

![Prototipos](./wireframes.svg)
