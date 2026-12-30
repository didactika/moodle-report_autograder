---
id: CFG
status: draft
origin: code
sourceOfTruth: code
---

# Configuración del proyecto

| Elemento de configuración | Valor |
| --- | --- |
| Lenguaje | PHP 7.4 o posterior, JavaScript, CSS |
| Framework | Moodle 4.0 a 5.2 (`version.php:33`) |
| Dependencia | `local_autograder` 2026101402 o posterior (`version.php:38`) |
| Persistencia | Ninguna propia; lee las tablas de Autograder y de Moodle |
| Pruebas | PHPUnit |
| Construcción | Grunt de Moodle, para los scripts AMD |
| Integración continua | `.github/workflows/ci.yml` |

## Ajustes del sitio

El plugin no tiene ninguno. `settings.php:38` solo añade sus dos enlaces a los informes del sitio, como dice [Ajustes](page:reference/settings).

## Variables de entorno

Ninguna: el plugin solo lee la configuración de Moodle.
