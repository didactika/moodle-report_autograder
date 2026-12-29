---
title: Servicios web
summary: Las funciones que usan las páginas del informe.
order: 40
---

Las páginas del informe usan estas funciones, por AJAX. Solo leen, necesitan una sesión de Moodle y no están pensadas para otros sistemas.

| Función | Qué devuelve | Capacidad |
|---|---|---|
| `report_autograder_get_report` | Una página de filas de una actividad, un curso o el sitio | La del nivel |
| `report_autograder_search_filter_options` | Las opciones de los filtros de curso y actividad | La del nivel |
| `report_autograder_get_graders_overview` | Los cursos con quién podría calificar en cada uno | `report/autograder:viewsite` |
| `report_autograder_get_graders` | Quién podría calificar en un curso y quién firmaría para cada estudiante | `report/autograder:viewsite` y `report/autograder:viewcourse` |

## `report_autograder_get_report`

| Parámetro | Significado |
|---|---|
| `cmid`, `courseid` | La actividad o el curso. Con los dos a 0, el sitio |
| `page`, `limit` | La página, desde 0, y sus filas: 0 para 12, hasta 200, o -1 para todas, hasta 1000 |
| `filters` | Una lista de `name` y `value`: `searchname`, `status`, `groupid`, `grading_date_from`, `grading_date_to`, `courseid` y `cmid` |
| `sortcolumn`, `sortdir` | `user_name` o `completed_at_sort`, y `asc` o `desc` |
| `withtotal` | Si se cuentan las filas y los estudiantes de cada estado. No hace falta al pasar de página |

Devuelve `data`, `totalrecords`, `statuscounts` (cuántas filas devuelve el filtro de cada estado), `page`, `limit` y `needsfilter`, que es verdadero cuando el informe del sitio no tiene curso ni actividad.

## `report_autograder_search_filter_options`

| Parámetro | Significado |
|---|---|
| `type` | `course`, `activity` o, solo para el sitio, `anycourse` |
| `query` | El texto que se busca |
| `cmid`, `courseid` | El nivel del informe |
| `filtercourseid` | El curso cuyas actividades se buscan, o 0 |

Devuelve hasta 30 opciones.

## Las funciones de los calificadores

| Parámetro | Significado |
|---|---|
| `search` | Un curso en la lista de cursos, un estudiante en un curso |
| `page`, `perpage` | La página, desde 0, y sus filas: 0 para 12, o -1 para todas, hasta 2000 |
| `courseid` | Solo `report_autograder_get_graders`: el curso |
| `students` | Solo `report_autograder_get_graders`: si se incluyen los estudiantes |
| `filter` | Solo `report_autograder_get_graders`: `all`, `fallback` o `nobody` |
