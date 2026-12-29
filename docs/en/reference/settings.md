---
title: Settings and tasks
summary: Where what the report shows is set, and the task of the plugin.
order: 10
---

## Settings

The plugin has no settings of its own. What it shows depends on:

| What | Where it is set |
|---|---|
| Who is graded, when and by whom | The settings of [Autograder](https://github.com/didactika/moodle-local_autograder), in the site and in each activity |
| Who reads each level | The [permissions](page:reference/permissions) |
| The guided tour | **Site administration > Appearance > User tours** |

## Tasks

The plugin has no scheduled tasks. On a new site, the ad hoc task `report_autograder\task\import_tours` adds the tour the first time cron runs.
