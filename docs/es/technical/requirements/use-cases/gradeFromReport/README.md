---
id: UC-005
name: gradeFromReport
title: Calificar a un estudiante desde el informe
actor: Teacher
package: Graders
status: draft
origin: code
sourceOfTruth: code
requirement: RF-005
includes:
extends:
entryPoints:
interface: screens
---

# UC-005 Calificar a un estudiante desde el informe

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/gradeFromReport/README.md) | [Diseño](../../../design/use-cases/gradeFromReport/README.md) | [Implementación](../../../implementation/use-cases/gradeFromReport/README.md) | [Pruebas](../../../implementation/use-cases/gradeFromReport/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Docente |
| Paquete | Calificadores |
| Objetivo | Llegar a la pantalla de calificación de un estudiante sin volver a buscarlo. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-005 |
| Entidades del dominio | Fila del informe, Nivel del informe |

## Contexto

Cada fila del informe de una tarea o de un foro tiene **Calificar al usuario**. La calificación se pone en la pantalla de la actividad, no en el informe.

Cómo se hace: [Leer el informe de una actividad](page:guides/teachers/activity-report).

## Precondiciones

- El informe de una actividad está abierto.

## Postcondiciones

- Éxito: La pantalla de calificación de la actividad se abre en ese estudiante.
- Fallo: La fila no ofrece calificar.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Abre el informe de una tarea. | Comprueba que el docente puede calificarla y añade **Calificar al usuario** a cada fila. |
| 2 | Selecciona **Calificar al usuario**. | Abre la pantalla de calificación de la tarea en ese estudiante. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 1 | Es el informe de un foro con calificación de todo el foro. | Abre la calificación del foro sobre el informe. | Paso 0 |
| A2 | 1 | Es otro tipo, otro nivel, o el docente no puede calificar. | Deja las filas sin la acción. | Paso 0 |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-006 | El plugin solo lee: nunca califica y nunca cambia una decisión. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)

## Prototipos

![Prototipos](./wireframes.svg)
