---
id: UC-001
name: viewReport
title: Ver el informe de una actividad o de un curso
actor: Teacher
package: Reading
status: draft
origin: code
sourceOfTruth: code
requirement: RF-001
includes:
extends:
entryPoints:
interface: screens
---

# UC-001 Ver el informe de una actividad o de un curso

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/viewReport/README.md) | [Diseño](../../../design/use-cases/viewReport/README.md) | [Implementación](../../../implementation/use-cases/viewReport/README.md) | [Pruebas](../../../implementation/use-cases/viewReport/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Docente |
| Paquete | Lectura del informe |
| Objetivo | Saber qué decidió Autograder para cada estudiante, y quién espera. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-001 |
| Entidades del dominio | Fila del informe, Nivel del informe, Estado de la fila, Grupos visibles, Capacidad de lectura, Calificador posible |

## Contexto

El menú de la actividad y los informes del curso tienen el enlace **Informe de Autograder**.

Cómo se hace: [Leer el informe de una actividad](page:guides/teachers/activity-report).

## Precondiciones

- El docente tiene `report/autograder:view` en la actividad, o `report/autograder:viewcourse` en el curso.
- Autograder está activado en la actividad, o en alguna del curso.

## Postcondiciones

- Éxito: La tabla muestra a los estudiantes que el docente puede ver.
- Fallo: La página no se abre.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Abre **Informe de Autograder**. | Comprueba la capacidad del nivel. |
| 2 |  | Lee las 12 primeras filas, de los grupos que el docente puede ver. |
| 3 |  | Muestra cada estudiante con el estado, la fecha, la calificación y el calificador. |
| 4 | Abre los detalles de una fila. | Explica la fecha, la calificación provisional o lo que falló. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 1 | El docente no tiene la capacidad. | Rechaza la página. | Paso 0 |
| A2 | 2 | El docente no está en ningún grupo de una actividad con grupos separados. | No muestra ningún estudiante de esa actividad. | Paso 0 |
| A3 | 3 | Nadie podría firmar la calificación de un estudiante pendiente. | Marca los detalles de la fila como un problema. | Paso 4 |
| A4 | 3 | El docente no puede ver los fallos. | Muestra a los estudiantes con error como no autocalificados. | Paso 4 |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-001 | Hay una fila por cada estudiante y actividad con Autograder activado. Un estudiante sin decisión aparece como sin entregar. |
| RN-003 | Solo quien tiene `report/autograder:viewfailed` ve los fallos y sus motivos. Los demás ven a esos estudiantes como no autocalificados. |
| RN-004 | En una actividad con grupos separados, un docente ve solo a los estudiantes de los grupos que puede ver. |
| RN-005 | Una fila pendiente muestra la calificación que recibiría ahora el estudiante y el docente que la firmaría. La de un foro es la calificación de todo el foro, no la de sus valoraciones. |
| RN-006 | El plugin solo lee: nunca califica y nunca cambia una decisión. |
| RN-007 | Un estudiante que no puede abrir la actividad por sus restricciones de acceso no aparece como sin entregar. |
| RN-009 | Una lista muestra 12 filas por página, y ofrece 24, 48, 96 y todas. Todas son hasta 1000 filas en el informe y 2000 en la página de calificadores. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)

## Prototipos

![Prototipos](./wireframes.svg)
