---
id: ANA
status: draft
origin: code
sourceOfTruth: code
---

# Análisis

## Clases de análisis

Cada caso de uso tiene una frontera. Cada concepto principal tiene un control, que es el único que lo cambia. Una frontera habla con controles, nunca con los conceptos.

![Clases de análisis](./class-diagram.svg)

### Lectura del informe

![Clases de análisis de Lectura del informe](./class-diagram-reading.svg)

### Calificadores

![Clases de análisis de Calificadores](./class-diagram-graders.svg)

### Recorrido guiado

![Clases de análisis de Recorrido guiado](./class-diagram-tour.svg)

## Realizaciones de casos de uso

| ID | Caso de uso | Colaboración |
| --- | --- | --- |
| UC-001 | [Ver el informe de una actividad o de un curso](./use-cases/viewReport/README.md) | [colaboración](./use-cases/viewReport/collaboration.svg) |
| UC-002 | [Ver el informe del sitio](./use-cases/viewSiteReport/README.md) | [colaboración](./use-cases/viewSiteReport/collaboration.svg) |
| UC-003 | [Ver quién podría calificar en cada curso](./use-cases/viewGraders/README.md) | [colaboración](./use-cases/viewGraders/collaboration.svg) |
| UC-004 | [Acotar el informe](./use-cases/narrowReport/README.md) | [colaboración](./use-cases/narrowReport/collaboration.svg) |
| UC-005 | [Calificar a un estudiante desde el informe](./use-cases/gradeFromReport/README.md) | [colaboración](./use-cases/gradeFromReport/collaboration.svg) |
| UC-006 | [Importar el recorrido guiado](./use-cases/importTour/README.md) | [colaboración](./use-cases/importTour/collaboration.svg) |
