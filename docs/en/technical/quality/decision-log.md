---
id: LOG
status: draft
origin: code
sourceOfTruth: code
---

# Decisions and discarded ideas

## Decisions

| ID | Decision | Why | Code |
| --- | --- | --- | --- |
| DEC-001 | The report reads the tables of Autograder and has none of its own. | There is one truth about each decision, and no data to keep in step. | `classes/local/query/report_query.php:106` |
| DEC-002 | Filters, sorting and pages are done by the server. | A course can have thousands of rows. | `classes/external/get_report.php:103` |
| DEC-003 | The site report waits for a course or an activity. | Without one, it would read every enrolment of the site. | `classes/external/get_report.php:213` |
| DEC-004 | Autograder itself says who would sign. | What the report shows is what the grading does. | `classes/local/format/row_formatter.php:346` |
| DEC-005 | The grading is done in the screen of the activity. | Feedback, rubrics and notices keep working as in Moodle. | `classes/local/format/row_formatter.php:250` |

## Discarded

| Idea | Why it was discarded |
| --- | --- |
| Counting the students of each status on every page turn. | The numbers do not change with the page, so they are asked only with the total. |
| Showing the failures as such to everyone. | The reasons speak of roles and settings that only some readers can act on. |
