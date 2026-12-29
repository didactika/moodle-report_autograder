---
id: REQ
status: draft
origin: code
sourceOfTruth: code
---

# Requisitos

## Índice

- [Visión](./vision.md)
- [Actores](./actors.md)
- [Catálogo de requisitos](./requirements.md)

## Casos de uso

<!-- use-cases:start -->

6 casos de uso, 3 actores.

| ID | Caso de uso | Actor | Paquete | Requisito | Análisis | Diseño | Implementación | Estado |
| --- | --- | --- | --- | --- | --- | --- | --- | --- |
| UC-001 | [Ver el informe de una actividad o de un curso](./use-cases/viewReport/README.md) | [Docente](./context-teacher.svg) | Lectura del informe | RF-001 | [ficha](../analysis/use-cases/viewReport/README.md) | [ficha](../design/use-cases/viewReport/README.md) | [ficha](../implementation/use-cases/viewReport/README.md) | borrador |
| UC-002 | [Ver el informe del sitio](./use-cases/viewSiteReport/README.md) | [Administrador](./context-administrator.svg) | Lectura del informe | RF-002 | [ficha](../analysis/use-cases/viewSiteReport/README.md) | [ficha](../design/use-cases/viewSiteReport/README.md) | [ficha](../implementation/use-cases/viewSiteReport/README.md) | borrador |
| UC-003 | [Ver quién podría calificar en cada curso](./use-cases/viewGraders/README.md) | [Administrador](./context-administrator.svg) | Calificadores | RF-003 | [ficha](../analysis/use-cases/viewGraders/README.md) | [ficha](../design/use-cases/viewGraders/README.md) | [ficha](../implementation/use-cases/viewGraders/README.md) | borrador |
| UC-004 | [Acotar el informe](./use-cases/narrowReport/README.md) | [Docente](./context-teacher.svg), [Administrador](./context-administrator.svg) | Lectura del informe | RF-004 | [ficha](../analysis/use-cases/narrowReport/README.md) | [ficha](../design/use-cases/narrowReport/README.md) | [ficha](../implementation/use-cases/narrowReport/README.md) | borrador |
| UC-005 | [Calificar a un estudiante desde el informe](./use-cases/gradeFromReport/README.md) | [Docente](./context-teacher.svg) | Calificadores | RF-005 | [ficha](../analysis/use-cases/gradeFromReport/README.md) | [ficha](../design/use-cases/gradeFromReport/README.md) | [ficha](../implementation/use-cases/gradeFromReport/README.md) | borrador |
| UC-006 | [Importar el recorrido guiado](./use-cases/importTour/README.md) | [Sistema](./context-system.svg) | Recorrido guiado | RF-006 | [ficha](../analysis/use-cases/importTour/README.md) | [ficha](../design/use-cases/importTour/README.md) | [ficha](../implementation/use-cases/importTour/README.md) | borrador |

### Diagrama de casos de uso

![Casos de uso](./use-case-overview.svg)

### Por actor

#### Administrador

![Administrador](./use-cases-administrator.svg)

#### Sistema

![Sistema](./use-cases-system.svg)

#### Docente

![Docente](./use-cases-teacher.svg)

<!-- use-cases:end -->

## Convenciones

- El diagrama de contexto de un actor muestra las situaciones en que puede estar; cada flecha es un caso de uso.
- La especificación de un caso de uso es una conversación entre el actor y el sistema: la línea gruesa es el flujo principal, la discontinua una alternativa y la punteada el abandono. Los códigos `A1`, `A2`... son los de sus flujos alternativos.
