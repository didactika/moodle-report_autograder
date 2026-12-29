---
id: RQ
status: draft
origin: code
sourceOfTruth: code
---

# Catálogo de requisitos

## Funcionales

| ID | Requisito | Prioridad | Origen | Confirmado por | Casos de uso |
| --- | --- | --- | --- | --- | --- |
| RF-001 | Un docente lee el informe de una actividad o de un curso, solo con los estudiantes que puede ver. | Debe | `classes/external/get_report.php:103`, `classes/local/groups/group_access.php:100` | Responsable del producto | UC-001 |
| RF-002 | Un administrador lee el informe del sitio, una vez elegido un curso o una actividad. | Debe | `classes/external/get_report.php:213` | Responsable del producto | UC-002 |
| RF-003 | Un administrador ve quién podría firmar las calificaciones de cada curso, y quién firmaría para cada estudiante. | Debería | `classes/local/page/grader_list.php:251`, `classes/local/page/grader_list.php:129` | Responsable del producto | UC-003 |
| RF-004 | Un lector acota el informe por nombre, estado, grupo, fecha, actividad y curso, y ve cuántos estudiantes hay en cada estado. | Debe | `classes/local/query/filters.php:63`, `classes/external/search_filter_options.php:113` | Responsable del producto | UC-004 |
| RF-005 | Un docente va de una fila a la pantalla de calificación de la tarea o del foro. | Debería | `classes/local/page/grader_ui.php:38` | Responsable del producto | UC-005 |
| RF-006 | Un recorrido guiado presenta el informe la primera vez que se abre. | Podría | `classes/task/import_tours.php:27` | Responsable del producto | UC-006 |

## No funcionales

| ID | Atributo de calidad | Requisito | Medida | Prioridad |
| --- | --- | --- | --- | --- |
| RNF-001 | Integridad | El informe no cambia nada. | 2 servicios web de 2 son de tipo `read`. | Debe |
| RNF-002 | Seguridad | Cada nivel pide su propia capacidad, en la página y en los servicios. | 3 niveles, 3 capacidades, y 1 más para los fallos. | Debe |
| RNF-003 | Rendimiento | Una petición nunca lee todo el sitio. | 200 filas por página y 1000 con todas, como mucho. | Debe |
| RNF-004 | Privacidad | El plugin no guarda datos personales. | 0 tablas y 0 preferencias. | Debe |
| RNF-005 | Compatibilidad | El plugin funciona en Moodle 4.0 a 5.2. | Las comprobaciones automáticas pasan en 4 versiones: Moodle 4.0, 4.1, 4.5 y 5.2, en PostgreSQL y MariaDB. | Debe |
| RNF-006 | Localización | Todos los textos de la interfaz están en inglés, español, francés, italiano y portugués. | 5 idiomas con 142 textos cada uno. | Debería |

## Reglas de negocio

Las reglas están en el [modelo de dominio](../domain/README.md); cada caso de uso repite las que aplica.
