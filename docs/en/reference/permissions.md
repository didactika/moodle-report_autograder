---
title: Permissions
summary: The capabilities of the plugin and the roles that have them by default.
order: 20
---

| Capability | Name | Context | Default roles | What it allows |
|---|---|---|---|---|
| `report/autograder:view` | View the autograder report for an activity | Activity | Teacher, Manager | Read the report of an activity |
| `report/autograder:viewcourse` | View the autograder report for a whole course | Course | Teacher, Manager | Read the report of a course and, with the next one, who could grade in it |
| `report/autograder:viewsite` | View the autograder report for the whole site | System | Manager | Read the report of the site and **Graders by course** |
| `report/autograder:viewfailed` | See which autograder gradings failed, and why | Course | Manager | See the status **Failed** and its reason |

**Grade user** also asks for the capability to grade the activity. In separate groups, `moodle/site:accessallgroups` decides whether a teacher sees the students of every group.
