---
title: Ajustes y tareas
summary: Dónde se fija lo que muestra el informe, y la tarea del plugin.
order: 10
---

## Ajustes

El plugin no tiene ajustes propios. Lo que muestra depende de:

| Qué | Dónde se fija |
|---|---|
| A quién se califica, cuándo y quién firma | Los ajustes de [Autograder](https://github.com/didactika/moodle-local_autograder), en el sitio y en cada actividad |
| Quién lee cada nivel | Los [permisos](page:reference/permissions) |
| El recorrido guiado | **Administración del sitio > Apariencia > Recorridos de usuario** |

## Tareas

El plugin no tiene tareas programadas. En un sitio nuevo, la tarea ad hoc `report_autograder\task\import_tours` añade el recorrido la primera vez que se ejecuta el cron.
