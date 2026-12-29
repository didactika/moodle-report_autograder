---
id: VIS
status: draft
origin: code
sourceOfTruth: code
---

# Vision

## Problem

Autograder grades on its own, days after a student does an activity. Without a place to look, a teacher does not know who is waiting, until when, or with what grade; and an administrator finds out that a course has nobody to sign only when the grades fail.

## Users

- Teachers, who follow their activities and courses.
- Site administrators, who watch the grading of the site.

## Goals

- See, for each student, the status, the date, the grade and who signs it.
- See what will happen to a pending student before it happens.
- Find the failures, with their reason.
- Know in time which courses have nobody who can sign.
- Go from a row to the grading screen of the activity.

## Out of scope

- Grading, or changing what was decided: that is done by [Autograder](https://github.com/didactika/moodle-local_autograder) and by the teachers.
- Downloading the report.
- Saving data of its own.
