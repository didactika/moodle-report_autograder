---
id: RSK
status: draft
origin: code
sourceOfTruth: code
---

# Riesgos

Exposición: alta, media o baja. Arquitectura: sí cuando el riesgo puede cambiar la estructura del plugin.

| ID | Riesgo | Exposición | Arquitectura | Mitigación | Casos de uso |
| --- | --- | --- | --- | --- | --- |
| R-001 | Un cambio en las tablas de Autograder rompe el informe. | alta | sí | El plugin exige la versión de Autograder con la que se publicó. | viewReport, viewSiteReport |
| R-002 | Un docente ve a estudiantes de un grupo que no es suyo. | alta | sí | Los grupos se aplican en la consulta, y hay pruebas de cada modo de grupos. | viewReport, narrowReport |
| R-003 | Un curso grande hace lento el informe. | media | no | Páginas de 12 filas, con un límite, y una sola consulta por página. | viewReport, narrowReport |
| R-004 | Las pantallas de las dos líneas dejan de comportarse igual. | baja | no | Las dos líneas comparten los servicios y sus pruebas. | viewReport, viewGraders, gradeFromReport, importTour |
