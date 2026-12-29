---
id: CFG
status: draft
origin: code
sourceOfTruth: code
---

# Configuración del proyecto

| Elemento de configuración | Valor |
| --- | --- |
| Lenguaje | PHP 8.3 o posterior, TypeScript, SCSS |
| Framework | Moodle 5.3 (`version.php:33`) |
| Dependencia | `local_autograder` 2026101902 o posterior (`version.php:38`) |
| Persistencia | Ninguna propia; lee las tablas de Autograder y de Moodle |
| Pruebas | PHPUnit, Behat |
| Construcción | La construcción de React y SCSS de Moodle |
| Integración continua | `.github/workflows/ci.yml` |

## Ajustes del sitio

El plugin no tiene ninguno. `settings.php:38` solo añade sus dos enlaces a los informes del sitio, como dice [Ajustes](page:reference/settings).

## Variables de entorno

Ninguna: el plugin solo lee la configuración de Moodle.
