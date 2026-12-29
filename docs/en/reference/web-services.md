---
title: Web services
summary: The functions that the pages of the report use.
order: 40
---

The pages of the report use these functions, over AJAX. They only read, need a session of Moodle and are not made for other systems.

| Function | What it returns | Capability |
|---|---|---|
| `report_autograder_get_report` | A page of rows of an activity, a course or the site | The one of the level |
| `report_autograder_search_filter_options` | The options of the course and activity filters | The one of the level |
| `report_autograder_get_graders_overview` | The courses with who could grade in each | `report/autograder:viewsite` |
| `report_autograder_get_graders` | Who could grade in a course and who would sign for each student | `report/autograder:viewsite` and `report/autograder:viewcourse` |

## `report_autograder_get_report`

| Parameter | Meaning |
|---|---|
| `cmid`, `courseid` | The activity or the course. With both at 0, the site |
| `page`, `limit` | The page, from 0, and its rows: 0 for 12, up to 200, or -1 for all, up to 1,000 |
| `filters` | A list of `name` and `value`: `searchname`, `status`, `groupid`, `grading_date_from`, `grading_date_to`, `courseid` and `cmid` |
| `sortcolumn`, `sortdir` | `user_name` or `completed_at_sort`, and `asc` or `desc` |
| `withtotal` | Whether to count the rows and the students of each status. Not needed to turn a page |

It returns `data`, `totalrecords`, `statuscounts` (how many rows the filter of each status returns), `page`, `limit` and `needsfilter`, which is true when the site report has no course or activity.

## `report_autograder_search_filter_options`

| Parameter | Meaning |
|---|---|
| `type` | `course`, `activity` or, only for the site, `anycourse` |
| `query` | The text to search |
| `cmid`, `courseid` | The level of the report |
| `filtercourseid` | The course whose activities are searched, or 0 |

It returns up to 30 options.

## The functions of the graders

| Parameter | Meaning |
|---|---|
| `search` | A course in the overview, a student in a course |
| `page`, `perpage` | The page, from 0, and its rows: 0 for 12, or -1 for all, up to 2,000 |
| `courseid` | Only `report_autograder_get_graders`: the course |
| `students` | Only `report_autograder_get_graders`: whether to list the students |
| `filter` | Only `report_autograder_get_graders`: `all`, `fallback` or `nobody` |
