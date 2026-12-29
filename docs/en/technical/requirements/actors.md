---
id: ACT
status: draft
origin: code
sourceOfTruth: code
---

# Actors

| Actor | Type | Goal | Related use cases |
| --- | --- | --- | --- |
| Teacher | Primary | Follows the students of their activities and courses. Has `report/autograder:view` and `report/autograder:viewcourse`. | [UC-001](./use-cases/viewReport/README.md), [UC-004](./use-cases/narrowReport/README.md), [UC-005](./use-cases/gradeFromReport/README.md) |
| Administrator | Primary | Watches the grading of the whole site. Has `report/autograder:viewsite`. | [UC-002](./use-cases/viewSiteReport/README.md), [UC-003](./use-cases/viewGraders/README.md), [UC-004](./use-cases/narrowReport/README.md) |
| System | System | Moodle, which installs and updates the plugin. | [UC-006](./use-cases/importTour/README.md) |
