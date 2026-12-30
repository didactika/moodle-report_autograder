---
id: DES
status: draft
origin: code
sourceOfTruth: code
---

# Design

## Architecture

The Autograder report is a Moodle report plugin that reads the tables of [Autograder](https://github.com/didactika/moodle-local_autograder) and saves nothing. It has three layers:

- **Entry points**: two pages (`index.php`, `graders.php`), the links in the menus of the activity, the course and the site, two web services and the installation, which adds the guided tour.
- **Query**: `local\query` knows the level, the filters and the query; `local\groups` and `local\availability` take out what the reader or the student cannot see.
- **Presentation**: `local\format` turns each row into what is read, with its status, provisional grade and grader.

The report page is a Mustache template that AMD scripts (`amd/src`) fill in through the web services. The graders page is drawn by the server.

## Levels

| Level | Address | Capability |
| --- | --- | --- |
| Activity | `index.php?cmid=` | `report/autograder:view` |
| Course | `index.php?courseid=` | `report/autograder:viewcourse` |
| Site | `index.php` | `report/autograder:viewsite` |

The level comes from `classes/local/query/scope.php:77`, and the page and the services ask for its capability with `classes/local/query/scope.php:160`.

## Status of each row

| Decision of Autograder | Status |
| --- | --- |
| None | Not submitted |
| `pending` | Pending |
| `graded` | Autograded |
| `manual` | Graded by a teacher |
| `failed` | Failed, or Not autograded without the capability |
| `cancelled`, `skipped` | Not autograded |

The **Not autograded** filter also lists the `failed` rows to whoever may see failures, and its number counts them.

The translation is in `classes/local/format/status.php:64`.

## Design classes

![Packages](./class-diagram.svg)

### Query of the report

![Query of the report](./class-diagram-query.svg)

### What each row shows

![What each row shows](./class-diagram-format.svg)

## Components

![Components](./components/components.svg)

## Data model

![Data model](./data-model/data-model.svg)

## Deployment

![Deployment](./deployment/deployment.svg)

## Project configuration

[Languages, framework, tests and settings](./project-configuration.md)

## Use-case realizations

| ID | Use case | Sequence |
| --- | --- | --- |
| UC-001 | [View the report of an activity or a course](./use-cases/viewReport/README.md) | [sequence](./use-cases/viewReport/sequence.svg) |
| UC-002 | [View the report of the site](./use-cases/viewSiteReport/README.md) | [sequence](./use-cases/viewSiteReport/sequence.svg) |
| UC-003 | [View who could grade each course](./use-cases/viewGraders/README.md) | [sequence](./use-cases/viewGraders/sequence.svg) |
| UC-004 | [Narrow the report](./use-cases/narrowReport/README.md) | [sequence](./use-cases/narrowReport/sequence.svg) |
| UC-005 | [Grade a student from the report](./use-cases/gradeFromReport/README.md) | [sequence](./use-cases/gradeFromReport/sequence.svg) |
| UC-006 | [Import the guided tour](./use-cases/importTour/README.md) | [sequence](./use-cases/importTour/sequence.svg) |
