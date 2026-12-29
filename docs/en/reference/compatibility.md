---
title: Compatibility
summary: Supported Moodle versions, branches and releases, and how to move between them.
order: 50
---

| Moodle | Branch | Releases | PHP |
|---|---|---|---|
| 4.0 to 5.2 | `MOODLE_400_STABLE` | `X.Y.Z-m400` | As Moodle requires |
| 5.3 | `main` | `X.Y.Z-m503` | 8.3 or later |

Both lines do the same. The 5.3 line does not install on 5.2, nor the other one on 5.3.

Each release of the report asks for a version of [Autograder](https://github.com/didactika/moodle-local_autograder). Moodle does not install the report until Autograder is that version or a later one.

## Moving to Moodle 5.3

When you upgrade Moodle to 5.3, replace Autograder and the report with their `-m503` releases as part of the upgrade.
