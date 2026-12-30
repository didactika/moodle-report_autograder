---
id: UC-006
name: importTour
title: Importar el recorrido guiado
actor: System
package: Tour
status: draft
origin: code
sourceOfTruth: code
requirement: RF-006
includes:
extends:
entryPoints:
interface: api
---

# UC-006 Importar el recorrido guiado

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | **Requisitos** | [Análisis](../../../analysis/use-cases/importTour/README.md) | [Diseño](../../../design/use-cases/importTour/README.md) | [Implementación](../../../implementation/use-cases/importTour/README.md) | [Pruebas](../../../implementation/use-cases/importTour/README.md#pruebas) |

## Información del caso de uso

| Campo | Valor |
| --- | --- |
| Actor | Sistema |
| Paquete | Recorrido guiado |
| Objetivo | Que el informe se explique solo la primera vez que se abre. |
| Tipo | Primario, esencial |
| Nivel | Objetivo de usuario |
| Requisito | RF-006 |
| Entidades del dominio | Recorrido guiado |

## Contexto

Moodle instala o actualiza el plugin. Después, el recorrido está en los recorridos de usuario del sitio, donde un administrador puede cambiarlo o desactivarlo.

Cómo se hace: [Seguir el recorrido guiado](page:guides/guided-tour).

## Precondiciones

- El sitio tiene los recorridos de usuario de Moodle.

## Postcondiciones

- Éxito: El sitio tiene el recorrido una vez.
- Fallo: El informe funciona sin recorrido.

## Flujo principal

| Paso | Actor | Sistema |
| --- | --- | --- |
| 1 | Instala o actualiza el plugin. | Busca el recorrido por su nombre. |
| 2 |  | Lo añade a los recorridos de usuario. |

## Flujos alternativos

| ID | Empieza en el paso | Condición | Comportamiento | Termina |
| --- | --- | --- | --- | --- |
| A1 | 1 | El sitio ya tiene el recorrido. | Lo deja como está. | Paso 0 |
| A2 | 1 | Es un sitio nuevo y los recorridos de usuario aún no están instalados. | Deja una tarea que lo añade con el siguiente cron. | Paso 0 |
| A3 | 1 | El sitio no tiene los recorridos de usuario. | No añade nada. | Paso 0 |

## Reglas de negocio

| ID | Regla |
| --- | --- |
| RN-011 | El recorrido guiado se añade una vez. Si el sitio ya lo tiene, cambiado o no, se queda como está. |

## Especificación

Fuente de verdad del comportamiento: [specification.puml](./specification.puml)

![Especificación](./specification.svg)
