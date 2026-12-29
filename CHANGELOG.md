# Changelog

All notable changes to this plugin will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

<!--
.github/workflows/release.yml reads this file: when $plugin->release changes
in version.php on `main` OR on any MOODLE_XXX_STABLE branch, it looks for a
"## [<that release>]" heading below and uses everything under it, verbatim,
as the GitHub Release body. If no such heading exists yet, the release still
happens but with a generic one-line release note instead.

Keep an "## [Unreleased]" section above the latest release for changes that
have not shipped yet; rename it to "## [x.y.z]" (matching $plugin->release)
when you cut that release, and start a fresh "## [Unreleased]" above it. Each
branch keeps its own CHANGELOG.md history from the point it was cut, same as
its own $plugin->release line -- no need to reconcile entries across branches.
-->

## [Unreleased]

## [1.3.3-m400] - 2026-12-28

### Fixed

- The message of the site report that waits for a filter asks only for a course or an activity, the two filters that show its rows.
- The number beside **Not autograded** in the status filter counts the failed rows that the filter lists for those who may see failures.
- The grade that a forum is going to get with a scale is read from the scale of the whole forum grade, not from the one of its ratings.
- The Spanish interface says **guía de evaluación** for a marking guide.
- The usual periods of the date filter, such as **Today**, are counted from the current day in the time zone of the person in Moodle, not in the one of the browser. The days of the filter are also read in that time zone, not in the one of the server, and a date that does not exist is ignored.

## [1.3.2-m400] - 2026-12-28

### Fixed

- The text of a warning reads on its yellow tint: its contrast reaches the 4.5:1 that WCAG 2 AA asks for.

## [1.3.0-m400] - 2026-11-24

The report follows the Didactika design system, every filter is a menu, and its statuses show how many students each has.

### Added

- A head with what each report is about, as the other screens of Didactika have.
- Every filter is a menu with the shape of a select: the status with a checkbox and the number of students of each, counted inside every other filter, the course and the activity with a search inside, the group and the date. None of them offers its base state, and a chosen one shows a cross that takes it back to it.
- A search field empties with a small button of its own instead of the cross the browser draws.

### Changed

- The report is drawn only with the classes of Bootstrap and of Moodle, restyled inside the report, so a theme restyles it with Bootstrap.
- When the filters are grouped in one menu, Filters, the button that clears every filter is the last thing of the group.
- It needs Autograder 1.2.0, which offers Autograder only for the activities that take the work of students.

### Fixed

- The button that clears a search field no longer moves when the pointer is over it: it is centred with auto margins and keeps its place whatever the theme does to a button on hover.
- The report opens on Moodle 4.0, whose icon system has no `instance()` and raised an error that left the table empty.

## [1.1.0-m400] - 2026-10-19

First release of the Moodle 4.0 to 5.2 line, on `MOODLE_400_STABLE`. The Moodle 5.3 line is on `main` (1.1.0-m503).

### Changed

- The report installs on Moodle 4.0 to 5.2 and works with Autograder from the same line, 1.1.0-m400 or later; the web service classes take the `core_external` names through an alias on Moodle 4.0 and 4.1, which only have the old ones.
- The pipeline tests Moodle 4.0 and 5.2 and the releases of 4.1 and 4.5 between them.

## [1.0.3-m405] - 2026-10-13

### Changed

- The release number now indicates the lowest Moodle version the plugin supports: -m405

### Fixed

- Moment.js and the date range picker of the grading date filter are AMD modules (`report_autograder/datelib/moment` and `report_autograder/datelib/daterangepicker`) imported by the filters, instead of scripts added to the page with `define()` hidden and `window.jQuery` and `window.$` set. While `define()` was hidden, any other AMD module requested at the same moment failed with "define is not a function". The libraries are unchanged and are still declared in `thirdpartylibs.xml`.
- The all-courses search of the graders page (`report_autograder_search_filter_options`, type `anycourse`) answers only at site level, where `report/autograder:viewsite` was checked. Somebody who could read the report of one activity or one course could use it to list the name of every course of the site, hidden ones included.

## [1.0.1] - 2026-10-06

### Fixed

- The icons that explain a status or a grading problem open their popover again on Moodle 5.0 and later, which reads Bootstrap 5's own attribute names.

### Changed

- Compatibility with Moodle 5.3 (now 4.5 to 5.3).
- Tests set the group mode through the course format actions on Moodle 5.2+, instead of `set_coursemodule_groupmode()`, which 5.2 deprecated (MDL-86857).
- CI runs Moodle 5.3 against PostgreSQL 17 and MariaDB 11.4, the minimum versions it requires.
- CI tests the two ends of the supported range plus any version listed in MOODLE_EXTRA_VERSIONS, so raising the ceiling no longer quietly stops testing the version below it. It currently tests 4.5, 5.2 and 5.3.

## [1.0.0] - 2026-09-30

First public release.

### Added

- Report of Autograder's decisions at three levels: one activity, one course and the whole site.
- For each student: their status, when they will be or were graded and on what basis, the grade, and the teacher it is or would be attributed to.
- Flagging of pending students who have nobody able to grade them, so the problem can be fixed before the date arrives.
- Counts of students per status on the course and site reports, each opening the matching list.
- Filters by course, activity, group, status and grading date, and search by student.
- *Graders by course* page showing which teacher each student of a course would be graded as.
- Respect for separate groups, and a dedicated capability to see failed gradings and their reasons.
- Privacy API support: the report stores no personal data of its own.
