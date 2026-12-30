---
id: DOM
status: draft
origin: code
sourceOfTruth: code
---

# Modelo de dominio

## Propósito

Autograder decide y califica; este plugin muestra lo que decidió. El modelo nombra lo que ve un lector: una fila por estudiante y actividad, el nivel en que se lee y el estado de la fila. Las palabras están en el [glosario](./glossary.md).

## Jerarquía de entidades

La posición vertical de una entidad expresa su importancia para el objetivo del proyecto. No es herencia ni composición UML.

| Nivel | Significado | Entidades | Por qué están aquí |
| --- | --- | --- | --- |
| 1 | Núcleo: el proyecto no puede existir sin ellas | Fila del informe | El plugin existe para mostrar el estado, la fecha, la calificación y el calificador de un estudiante en una actividad. |
| 2 | Estructurales: dependen directamente del núcleo | Nivel del informe, Estado de la fila | Una fila pertenece a un nivel de lectura y tiene un estado. |
| 3 | Detalle: cualifican o especializan el nivel 2 | Filtro del informe, Grupos visibles, Calificador posible | Acotan lo que ve un lector, o nombran a quien calificaría. |
| 4 | Apoyo: catálogos, auditoría, configuración | Capacidad de lectura, Recorrido guiado | Deciden quién lee cada nivel y presentan la página. |

## Diagramas

![Modelo de dominio](./domain-model.svg)

![Modelo de dominio simplificado](./domain-model-simple.svg)

## Diccionario de entidades

| Entidad | Nivel | Definición | Atributos clave | Atributos omitidos y motivo |
| --- | --- | --- | --- | --- |
| Fila del informe | 1 | Un estudiante en una actividad con Autograder activado, tal como lo ve el lector. | fecha, calificación, calificador, grupos | No se guarda: sale de las decisiones de Autograder y del libro de calificaciones. |
| Nivel del informe | 2 | Lo que abarca el informe: una actividad, un curso o el sitio. | nivel, actividad, curso | No se guarda: sale de la dirección de la página. |
| Estado de la fila | 2 | Lo que dice la fila del estudiante: pendiente, autocalificado, calificado por un docente, con error, no autocalificado o sin entregar. | el estado | Ninguno. |
| Filtro del informe | 3 | Algo que acota las filas: un nombre, un periodo, estados, un curso, una actividad o un grupo. | nombre, valor | No se guarda: viaja con cada petición. |
| Grupos visibles | 3 | Los grupos cuyos estudiantes puede ver el lector en una actividad. | grupos | Sigue el modo de grupos de Moodle y no se guarda. |
| Calificador posible | 3 | Un docente que podría firmar las calificaciones de un curso, o el calificador de reserva del sitio. | usuario de Moodle | Lo calcula Autograder; no se guarda. |
| Capacidad de lectura | 4 | El permiso para leer un nivel del informe, o para ver los fallos. | nombre | Pertenece a los roles de Moodle. |
| Recorrido guiado | 4 | Los siete pasos que presentan el informe la primera vez que se abre. | nombre, pasos | Es un recorrido de usuario de Moodle, no una tabla del plugin. |

## Reglas de negocio

| ID | Regla | Entidades | Fuente |
| --- | --- | --- | --- |
| RN-001 | Hay una fila por cada estudiante y actividad con Autograder activado. Un estudiante sin decisión aparece como sin entregar. | Fila del informe, Estado de la fila | `classes/local/query/report_query.php:106`, `classes/local/format/status.php:64` |
| RN-002 | El informe del sitio muestra filas solo cuando se elige un curso o una actividad, de modo que nunca pregunta por todas las matrículas del sitio a la vez. | Nivel del informe, Filtro del informe | `classes/local/query/filters.php:250`, `classes/external/get_report.php:213` |
| RN-003 | Solo quien tiene `report/autograder:viewfailed` ve los fallos y sus motivos. Los demás ven a esos estudiantes como no autocalificados. | Estado de la fila, Capacidad de lectura | `classes/local/format/status.php:64`, `classes/local/query/scope.php:169` |
| RN-004 | En una actividad con grupos separados, un docente ve solo a los estudiantes de los grupos que puede ver. | Grupos visibles, Fila del informe | `classes/local/groups/group_access.php:100`, `classes/local/query/report_query.php:443` |
| RN-005 | Una fila pendiente muestra la calificación que recibiría ahora el estudiante y el docente que la firmaría. La de un foro es la calificación de todo el foro, no la de sus valoraciones. | Fila del informe, Calificador posible | `classes/local/format/provisional_grade.php:46`, `classes/local/format/row_formatter.php:230` |
| RN-006 | El plugin solo lee: nunca califica y nunca cambia una decisión. | Fila del informe | `db/services.php:28` |
| RN-007 | Un estudiante que no puede abrir la actividad por sus restricciones de acceso no aparece como sin entregar. | Fila del informe, Nivel del informe | `classes/local/availability/availability_access.php:72`, `classes/local/query/report_query.php:312` |
| RN-008 | El número de estudiantes de cada estado tiene en cuenta todos los demás filtros, pero no el estado. Es el número de filas que muestra el filtro de ese estado. | Filtro del informe, Estado de la fila | `classes/local/query/report_query.php:77` |
| RN-009 | Una lista muestra 12 filas por página, y ofrece 24, 48, 96 y todas. Todas son hasta 1000 filas en el informe y 2000 en la página de calificadores. | Filtro del informe | `classes/external/get_report.php:227`, `classes/local/page/grader_list.php:232` |
| RN-010 | Los días de un periodo son los de la zona horaria del lector. | Filtro del informe | `classes/local/query/filters.php:128` |
| RN-011 | El recorrido guiado se añade una vez. Si el sitio ya lo tiene, cambiado o no, se queda como está. | Recorrido guiado | `lib.php:97` |
| RN-012 | Cada curso de la página de calificadores tiene un estado: puede firmar un docente, solo puede el calificador de reserva, o no puede nadie. | Calificador posible | `classes/local/page/grader_list.php:251` |

## Ciclos de vida

![Estado de una fila](./entity-states/entity-states.svg)
