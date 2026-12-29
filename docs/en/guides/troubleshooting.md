---
title: Troubleshooting
summary: What to check when something does not work as expected.
order: 90
---

| Symptom | Cause | Solution |
|---|---|---|
| The report is not in the menu of the activity or of the course | Autograder is off there, or you do not have the capability of that level | Turn Autograder on in the activity, or ask for the [capability](page:reference/permissions) |
| The site report shows no rows | No course or activity is chosen | [Choose one](page:guides/administrators/site-report). The other filters are not enough |
| A student is missing | They are not in your groups, have no active enrolment or cannot open the activity | See [Who sees what](page:concepts/who-sees-what) |
| A student who waits has nobody to sign | No teacher can grade the activity and see the student, and there is no fallback grader | Give a teacher the role or the group, or set a fallback grader in Autograder |
| You see **Not autograded** and a manager sees **Failed** | Only those with `report/autograder:viewfailed` see the failures | Ask for the capability if you have to solve them |
| The date has passed and the student is still pending | Cron is not running | Ask the administrator to check cron |
| The tour does not appear | You already saw it, or it is off in the site | [See it again](page:guides/guided-tour), or ask the administrator |
