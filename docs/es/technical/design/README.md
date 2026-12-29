---
id: DES
status: draft
origin: code
sourceOfTruth: code
---

# Diseño

## Arquitectura

El informe de Autograder es un plugin de informe de Moodle que lee las tablas de [Autograder](https://github.com/didactika/moodle-local_autograder) y no guarda nada. Tiene tres capas:

- **Puntos de entrada**: dos páginas (`index.php`, `graders.php`), los enlaces en los menús de la actividad, el curso y el sitio, dos servicios web y la instalación, que añade el recorrido guiado.
- **Consulta**: `local\query` conoce el nivel, los filtros y la consulta; `local\groups` y `local\availability` quitan lo que el lector o el estudiante no pueden ver.
- **Presentación**: `local\format` convierte cada fila en lo que se lee, con su estado, su calificación provisional y su calificador.

La página del informe es una plantilla Mustache que los scripts AMD (`amd/src`) rellenan con los servicios web. La página de calificadores la dibuja el servidor.

## Niveles

| Nivel | Dirección | Capacidad |
| --- | --- | --- |
| Actividad | `index.php?cmid=` | `report/autograder:view` |
| Curso | `index.php?courseid=` | `report/autograder:viewcourse` |
| Sitio | `index.php` | `report/autograder:viewsite` |

El nivel sale de `classes/local/query/scope.php:77`, y la página y los servicios piden su capacidad con `classes/local/query/scope.php:160`.

## Estado de cada fila

| Decisión de Autograder | Estado |
| --- | --- |
| Ninguna | Sin entregar |
| `pending` | Pendiente |
| `graded` | Autocalificado |
| `manual` | Calificado por un docente |
| `failed` | Con error, o No autocalificado sin la capacidad |
| `cancelled`, `skipped` | No autocalificado |

El filtro **No autocalificado** muestra además las filas `failed` a quien puede ver los fallos, y su número las cuenta.

La traducción está en `classes/local/format/status.php:64`.

## Clases de diseño

![Paquetes](./class-diagram.svg)

### Consulta del informe

![Consulta del informe](./class-diagram-query.svg)

### Lo que muestra cada fila

![Lo que muestra cada fila](./class-diagram-format.svg)

## Componentes

![Componentes](./components/components.svg)

## Modelo de datos

![Modelo de datos](./data-model/data-model.svg)

## Despliegue

![Despliegue](./deployment/deployment.svg)

## Configuración del proyecto

[Lenguajes, framework, pruebas y ajustes](./project-configuration.md)

## Realizaciones de casos de uso

| ID | Caso de uso | Secuencia |
| --- | --- | --- |
| UC-001 | [Ver el informe de una actividad o de un curso](./use-cases/viewReport/README.md) | [secuencia](./use-cases/viewReport/sequence.svg) |
| UC-002 | [Ver el informe del sitio](./use-cases/viewSiteReport/README.md) | [secuencia](./use-cases/viewSiteReport/sequence.svg) |
| UC-003 | [Ver quién podría calificar en cada curso](./use-cases/viewGraders/README.md) | [secuencia](./use-cases/viewGraders/sequence.svg) |
| UC-004 | [Acotar el informe](./use-cases/narrowReport/README.md) | [secuencia](./use-cases/narrowReport/sequence.svg) |
| UC-005 | [Calificar a un estudiante desde el informe](./use-cases/gradeFromReport/README.md) | [secuencia](./use-cases/gradeFromReport/sequence.svg) |
| UC-006 | [Importar el recorrido guiado](./use-cases/importTour/README.md) | [secuencia](./use-cases/importTour/sequence.svg) |
