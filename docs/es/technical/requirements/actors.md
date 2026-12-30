---
id: ACT
status: draft
origin: code
sourceOfTruth: code
---

# Actores

| Actor | Tipo | Objetivo | Casos de uso relacionados |
| --- | --- | --- | --- |
| Docente | Primario | Sigue a los estudiantes de sus actividades y cursos. Tiene `report/autograder:view` y `report/autograder:viewcourse`. | [UC-001](./use-cases/viewReport/README.md), [UC-004](./use-cases/narrowReport/README.md), [UC-005](./use-cases/gradeFromReport/README.md) |
| Administrador | Primario | Vigila la calificación de todo el sitio. Tiene `report/autograder:viewsite`. | [UC-002](./use-cases/viewSiteReport/README.md), [UC-003](./use-cases/viewGraders/README.md), [UC-004](./use-cases/narrowReport/README.md) |
| Sistema | Sistema | Moodle, que instala y actualiza el plugin. | [UC-006](./use-cases/importTour/README.md) |
