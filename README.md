# EEST Nº 3 "Eva Perón" — sitio web

El sitio se está rediseñando desde cero (nuevo diseño, UML y base de datos).

El código anterior quedó sin cambios en [`legacy/`](legacy/) como referencia. Para correrlo, ver [`legacy/readme.md`](legacy/readme.md).

## Sitio nuevo

Estructura:

- `public/`: docroot (páginas y `assets/`).
- `app/`: configuración y parciales compartidos (`head`, `nav`, `footer`).

Por ahora solo está la vista de escritorio, pantalla por pantalla, con datos de ejemplo (lo que va entre `[corchetes]` es placeholder). El responsive viene después.

Para verlo local:

```
php -S localhost:8080 -t public
```
