---
id: RQ
status: draft
origin: code
sourceOfTruth: code
---

# Requirements catalogue

## Functional

| ID | Requirement | Priority | Origin | Confirmed by | Use cases |
| --- | --- | --- | --- | --- | --- |
| RF-001 | A teacher reads the report of an activity or of a course, with only the students they can see. | Must | `classes/external/get_report.php:99`, `classes/local/groups/group_access.php:100` | Product owner | UC-001 |
| RF-002 | An administrator reads the report of the site, once a course or an activity is chosen. | Must | `classes/external/get_report.php:209` | Product owner | UC-002 |
| RF-003 | An administrator sees who could sign the grades of each course, and who would sign for each student. | Should | `classes/local/page/grader_list.php:251`, `classes/local/page/grader_list.php:129` | Product owner | UC-003 |
| RF-004 | A reader narrows the report by name, status, group, date, activity and course, and sees how many students are in each status. | Must | `classes/local/query/filters.php:63`, `classes/external/search_filter_options.php:109` | Product owner | UC-004 |
| RF-005 | A teacher goes from a row to the grading screen of the assignment or the forum. | Should | `classes/local/page/grader_ui.php:38` | Product owner | UC-005 |
| RF-006 | A guided tour presents the report the first time it is opened. | Could | `classes/task/import_tours.php:27` | Product owner | UC-006 |

## Non-functional

| ID | Quality attribute | Requirement | Measure | Priority |
| --- | --- | --- | --- | --- |
| RNF-001 | Integrity | The report changes nothing. | 4 web services out of 4 are of type `read`. | Must |
| RNF-002 | Security | Each level asks for its own capability, on the page and in the services. | 3 levels, 3 capabilities, and 1 more for the failures. | Must |
| RNF-003 | Performance | A request never reads the whole site. | 200 rows a page and 1,000 with all of them, at most. | Must |
| RNF-004 | Privacy | The plugin saves no personal data. | 0 tables and 0 preferences. | Must |
| RNF-005 | Compatibility | The plugin works on Moodle 5.3. | The automatic checks pass on 1 version, Moodle 5.3, on PostgreSQL and MariaDB. | Must |
| RNF-006 | Localization | Every text of the interface is in English, Spanish, French, Italian and Portuguese. | 5 languages with 141 texts each. | Should |

## Business rules

The rules are in the [domain model](../domain/README.md); each use case repeats those it applies.
