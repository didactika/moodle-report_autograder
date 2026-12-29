---
title: Permisos
summary: Las capacidades del plugin y los roles que las tienen por defecto.
order: 20
---

| Capacidad | Nombre | Contexto | Roles por defecto | Qué permite |
|---|---|---|---|---|
| `report/autograder:view` | Ver el informe de Autograder de una actividad | Actividad | Profesor, Gestor | Leer el informe de una actividad |
| `report/autograder:viewcourse` | Ver el informe de Autograder de un curso completo | Curso | Profesor, Gestor | Leer el informe de un curso y, con la siguiente, quién podría calificar en él |
| `report/autograder:viewsite` | Ver el informe de Autograder de todo el sitio | Sistema | Gestor | Leer el informe del sitio y **Calificadores por curso** |
| `report/autograder:viewfailed` | Ver qué calificaciones de Autograder fallaron y por qué | Curso | Gestor | Ver el estado **Con error** y su motivo |

**Calificar al usuario** pide además la capacidad de calificar la actividad. Con grupos separados, `moodle/site:accessallgroups` decide si un docente ve a los estudiantes de todos los grupos.
