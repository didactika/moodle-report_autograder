---
id: LOG
status: draft
origin: code
sourceOfTruth: code
---

# Decisiones e ideas descartadas

## Decisiones

| ID | Decisión | Motivo | Código |
| --- | --- | --- | --- |
| DEC-001 | El informe lee las tablas de Autograder y no tiene ninguna propia. | Hay una sola verdad sobre cada decisión, y ningún dato que mantener igualado. | `classes/local/query/report_query.php:106` |
| DEC-002 | Los filtros, el orden y las páginas los hace el servidor. | Un curso puede tener miles de filas. | `classes/external/get_report.php:103` |
| DEC-003 | El informe del sitio espera un curso o una actividad. | Sin ellos, leería todas las matrículas del sitio. | `classes/external/get_report.php:213` |
| DEC-004 | El propio Autograder dice quién firmaría. | Lo que muestra el informe es lo que hace la calificación. | `classes/local/format/row_formatter.php:346` |
| DEC-005 | Se califica en la pantalla de la actividad. | Los comentarios, las rúbricas y los avisos siguen funcionando como en Moodle. | `classes/local/format/row_formatter.php:250` |

## Descartadas

| Idea | Por qué se descartó |
| --- | --- |
| Contar los estudiantes de cada estado en cada cambio de página. | Los números no cambian con la página, así que solo se piden con el total. |
| Mostrar los fallos como tales a todos. | Los motivos hablan de roles y ajustes sobre los que solo algunos lectores pueden actuar. |
