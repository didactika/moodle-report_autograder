---
id: RSK
status: draft
origin: code
sourceOfTruth: code
---

# Risks

Exposure: high, medium or low. Architecture: yes when the risk can change the structure of the plugin.

| ID | Risk | Exposure | Architecture | Mitigation | Use cases |
| --- | --- | --- | --- | --- | --- |
| R-001 | A change in the tables of Autograder breaks the report. | high | yes | The plugin asks for the version of Autograder it was released with. | viewReport, viewSiteReport |
| R-002 | A teacher sees students of a group that is not theirs. | high | yes | The groups are applied in the query, and tests cover each group mode. | viewReport, narrowReport |
| R-003 | A large course makes the report slow. | medium | no | Pages of 12 rows, with a limit, and a single query for each page. | viewReport, narrowReport |
| R-004 | The screens of the two lines stop behaving the same. | low | no | Both lines share the services and their tests. | viewReport, viewGraders, gradeFromReport, importTour |
