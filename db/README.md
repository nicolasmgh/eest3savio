# Base de datos (rediseño)

Basada en el modelo v2 (UML + DER). El código viejo y su BD están en `legacy/` y no se tocan.

Los archivos no eligen base: la elegís vos en el comando. **Nunca los corras contra la base del sitio viejo.**

Instalación desde cero (borra y recrea las tablas de esa base):

```bash
mysql -u root -p -e "CREATE DATABASE eest3savio_nuevo CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
mysql -u root -p eest3savio_nuevo < db/schema.sql
mysql -u root -p eest3savio_nuevo < db/seed.sql     # datos de prueba (opcional)
```

Actualizar una base que ya existe, sin perder datos (usa `DB_NAME` del `.env`):

```bash
php bin/migrar.php --estado   # muestra las pendientes
php bin/migrar.php            # las aplica
```

Cada cambio de esquema va en `db/migraciones/NNN_nombre.sql` **y** en `schema.sql` (que siempre refleja el esquema completo y marca esa migración como aplicada en la tabla `migracion`). Las migraciones cambian estructura, no cargan datos de prueba.

Probado en MySQL 8.0, MySQL 8.4 y MariaDB 10.11. Las migraciones tienen que andar en los dos motores: nada exclusivo de MariaDB, como `ADD COLUMN IF NOT EXISTS` o `DROP COLUMN IF EXISTS` (MySQL 8 los rechaza). Si un cambio tiene que ser condicional, se mira `information_schema` y se arma con `PREPARE` (ejemplo en `015_panel_temas_especialidades.sql`). Antes de subir una migración: instalación limpia y base vieja + `bin/migrar.php` en ambos, y comparar las estructuras.

Accesos de prueba: `admin@eest3.test` / `admin123`, `editor@eest3.test` / `editor123`.
Alumnos: entran con legajo (`A-0001` … `A-0005`) y su DNI como contraseña (ver `seed.sql`).

Notas:
- Las vacantes viven solo en `vacante` (por período y año). Pases las lee de ahí.
- `documento_requerido` e `inscripcion_documento` no se crean todavía (en pausa hasta relevar en dirección).
- Las claves de `pagina_zona` del seed son tentativas.

Sección Trámites (20/12/2026): `evento.publico` y `evento.etiqueta`; horarios, contraturno, taller y preceptor en `curso` (cursos 1º1 a 7º7 tentativos hasta tener la lista real); datos de pantalla en `tramite`; `archivo_grupo` + `archivo.grupo_id`, `descripcion` y `requiere_aprobacion`; `sugerencia.email` (solo si no es anónima). Páginas `alumnos` y `familias` con sus zonas.

Sección 3 (20/12/2026, migración 002): `album.categoria`; zona `titular` en Institucional y `foto` opcional en los ítems de `equipo`; página `contacto` (zonas `intro`, `mapa`, `llegar`). La 002 también crea las páginas `alumnos` y `familias` si faltan.

Campus (20/12/2026, migración 003): `horario_bloque` (curso, día 1-5, inicio, fin, materia, tipo clase|taller) para la grilla del Perfil. Seed: horario de 4º1.

Reinscripción (22/12/2026, migración 016): `alumno.domicilio/localidad/telefono` y `alumno_responsable` (uno por alumno); `reinscripcion` (una por alumno y período: lo que tenía la escuela y lo que mandó, especialidad elegida/segunda/asignada, papeles, estado); `periodo_inscripcion.tipo` suma `reinscripcion`; `vacante_especialidad` (lugares en 4º); `inscripcion.turno_preferido`, estado `falta_papel` con `falta_detalle`/`falta_hasta`. Reglas en `config`: `reinscripcion_hasta_anio`, `reinscripcion_segunda_opcion`, `reinscripcion_firma_adulto`, `reinscripcion_papeles`, `inscripcion_papeles`, `pase_hasta_anio`. Datos de prueba aparte, con `php bin/demo.php` (tabla `dato_demo`, la crea el script).

Mesas (22/12/2026, migración 017): `mesa_inscripcion.otra_materia_estado` (pendiente|asociada|descartada) y `otra_materia_mesa_id`, para que secretaría asocie desde el panel la materia escrita a mano; `mesa_inscripcion.revisar` (se anotó sin cuenta cuando ya habían llegado muchas desde la misma red); `config.mesas_revisar_por_hora` (50).
