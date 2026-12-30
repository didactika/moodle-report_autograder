---
title: Solución de problemas
summary: Qué comprobar cuando algo no funciona como esperas.
order: 90
---

| Síntoma | Causa | Solución |
|---|---|---|
| El informe no está en el menú de la actividad o del curso | Autograder está desactivado ahí, o no tienes la capacidad de ese nivel | Activa Autograder en la actividad, o pide la [capacidad](page:reference/permissions) |
| El informe del sitio no muestra filas | No hay un curso o una actividad elegidos | [Elige uno](page:guides/administrators/site-report). Los demás filtros no bastan |
| Falta un estudiante | No está en tus grupos, no tiene una matrícula activa o no puede abrir la actividad | Consulta [Quién ve qué](page:concepts/who-sees-what) |
| Un estudiante que espera no tiene quien firme | Ningún docente puede calificar la actividad y ver al estudiante, y no hay calificador de reserva | Da el rol o el grupo a un docente, o fija un calificador de reserva en Autograder |
| Tú ves **No autocalificado** y un gestor ve **Con error** | Solo quien tiene `report/autograder:viewfailed` ve los fallos | Pide la capacidad si te toca resolverlos |
| La fecha ha pasado y el estudiante sigue pendiente | El cron no se ejecuta | Pide al administrador que compruebe el cron |
| El recorrido no aparece | Ya lo viste, o está desactivado en el sitio | [Vuelve a verlo](page:guides/guided-tour), o pregunta al administrador |
