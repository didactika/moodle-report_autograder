---
id: UC-006
name: importTour
title: Importar el recorrido guiado
status: draft
origin: code
sourceOfTruth: code
---

# UC-006 Importar el recorrido guiado — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/importTour/README.md) | **Análisis** | [Diseño](../../../design/use-cases/importTour/README.md) | [Implementación](../../../implementation/use-cases/importTour/README.md) | [Pruebas](../../../implementation/use-cases/importTour/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/importTour/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| System | frontera | Donde Moodle o el cron lo inicia. |
| GuidedTourController | control | Añade el recorrido guiado al sitio. |
| Recorrido guiado | entidad | Los siete pasos que presentan el informe la primera vez que se abre. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | `findByName` lo devuelve. |
| A2 | `postpone` deja la tarea. |
| A3 | El control termina en el acto. |

## Colaboración

![Colaboración](./collaboration.svg)
