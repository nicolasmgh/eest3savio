# Base de datos (rediseño)

Basada en el modelo v2 (UML + DER). El código viejo y su BD están en `legacy/` y no se tocan.

```bash
mysql -u root -p < db/schema.sql               # crea la base eest3savio (borra las tablas si existen)
mysql -u root -p eest3savio < db/seed.sql      # datos de prueba
```

Probado en MySQL 8.4 y MariaDB 10.11.

Accesos de prueba: `admin@eest3.test` / `admin123`, `editor@eest3.test` / `editor123`.
Alumnos: entran con legajo (`A-0001` … `A-0005`) y su DNI como contraseña (ver `seed.sql`).

Notas:
- Las vacantes viven solo en `vacante` (por período y año). Pases las lee de ahí.
- `documento_requerido` e `inscripcion_documento` no se crean todavía (en pausa hasta relevar en dirección).
- Las claves de `pagina_zona` del seed son tentativas.

Sección Trámites (20/12/2026): `evento.publico` y `evento.etiqueta`; horarios, contraturno, taller y preceptor en `curso` (cursos 1º1 a 7º7 tentativos hasta tener la lista real); datos de pantalla en `tramite`; `archivo_grupo` + `archivo.grupo_id`, `descripcion` y `requiere_aprobacion`; `sugerencia.email` (solo si no es anónima). Páginas `alumnos` y `familias` con sus zonas.
