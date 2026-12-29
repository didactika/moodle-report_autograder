---
title: Compatibilidad
summary: Versiones de Moodle admitidas, ramas y versiones publicadas, y cómo pasar de una a otra.
order: 50
---

| Moodle | Rama | Versiones publicadas | PHP |
|---|---|---|---|
| 4.0 a 5.2 | `MOODLE_400_STABLE` | `X.Y.Z-m400` | El que exija Moodle |
| 5.3 | `main` | `X.Y.Z-m503` | 8.3 o posterior |

Las dos líneas hacen lo mismo. La línea de 5.3 no se instala en 5.2, ni la otra en 5.3.

Cada versión del informe pide una versión de [Autograder](https://github.com/didactika/moodle-local_autograder). Moodle no instala el informe hasta que Autograder tiene esa versión o una posterior.

## Pasar a Moodle 5.3

Cuando actualices Moodle a 5.3, sustituye Autograder y el informe por sus versiones `-m503` como parte de la actualización.
