---
id: UC-003
name: viewGraders
title: Ver quién podría calificar en cada curso
actor: Administrator
package: Graders
status: draft
origin: code
sourceOfTruth: code
requirement: RF-003
includes:
extends:
entryPoints:
interface: screens
---

# UC-003 Ver quién podría calificar en cada curso

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/viewGraders/README.md) | [Diseño](../../../design/use-cases/viewGraders/README.md) | [Implementación](../../../implementation/use-cases/viewGraders/README.md) | [Pruebas](../../../implementation/use-cases/viewGraders/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Administrador |
| Paquete | Calificadores |
| Objetivo | Encontrar los cursos donde nadie puede firmar antes de que fallen las calificaciones. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-003 |
| Entidades del dominio | Calificador posible, Capacidad de lectura |

## Contexto

La página **Calificadores por curso** muestra los cursos con Autograder activado, con quién podría firmar en cada uno.

Cómo se hace: [Comprobar quién podría calificar](page:guides/administrators/graders-by-course).

## Precondiciones

- El administrador tiene `report/autograder:viewsite`, y `report/autograder:viewcourse` en el curso que abre.

## Postcondiciones

- Éxito: El administrador sabe quién firmaría para cada estudiante.
- Fallo: El curso no se abre.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Abre **Calificadores por curso**. | Muestra los cursos con su estado y los docentes que podrían firmar. |
| 2 | Busca un curso y lo abre. | Muestra **Quién podría calificar aquí** y los 12 primeros estudiantes, cada uno con quien firmaría. |
| 3 | Deja solo a los estudiantes que nadie calificaría. | Lee de nuevo a los estudiantes y muestra esos. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 1 | Ningún docente puede firmar en un curso. | Marca el curso: solo firma el calificador de reserva, o no firma nadie. | Paso 2 |
| A2 | 2 | El administrador no puede leer ese curso. | Lo rechaza. | Paso 0 |
| A3 | 3 | Ningún estudiante coincide. | Dice que no hay ninguno. | Paso 0 |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-006 | El plugin solo lee: nunca califica y nunca cambia una decisión. |
| RN-009 | Una lista muestra 12 filas por página, y ofrece 24, 48, 96 y todas. Todas son hasta 1000 filas en el informe y 2000 en la página de calificadores. |
| RN-012 | Cada curso de la página de calificadores tiene un estado: puede firmar un docente, solo puede el calificador de reserva, o no puede nadie. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)

## Prototipos

![Prototipos](./wireframes.svg)
