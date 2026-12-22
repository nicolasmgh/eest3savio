<?php
declare(strict_types=1);

/*
 * Datos de prueba para mostrar inscripciones y reinscripción de punta a punta.
 *   php bin/demo.php cargar   carga alumnos, inscripciones y reinscripciones de prueba
 *   php bin/demo.php sacar    borra todo lo que cargó (y nada más)
 *   php bin/demo.php estado   cuenta lo que hay cargado
 *
 * Sirve en una base nueva o en una ya cargada (como la de Nicolas): cada fila que crea
 * queda anotada en la tabla dato_demo, y "sacar" borra solo esas. Se distinguen a simple
 * vista: legajos DEMO-0001…, DNI 90…/91…, correos @demo.invalid (que nunca se mandan).
 * Si ya existe un período de inscripción para el ciclo que viene, lo usa y no lo borra.
 */

use App\Core\Database;
use App\Core\Password;
use App\Services\InscripcionService;
use App\Services\ReinscripcionService;

if (PHP_SAPI !== 'cli') {
    exit("Solo por consola.\n");
}

require dirname(__DIR__) . '/app/bootstrap.php';

$pdo = Database::pdo();
$tablas = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
if (!in_array('reinscripcion', $tablas, true)) {
    exit("Falta la tabla reinscripcion: corré antes php bin/migrar.php\n");
}
$pdo->exec('CREATE TABLE IF NOT EXISTS dato_demo (
  tabla  VARCHAR(40) NOT NULL,
  id     INT UNSIGNED NOT NULL,
  PRIMARY KEY (tabla, id)
) ENGINE=InnoDB');

$accion = $argv[1] ?? '';
$anotar = function (string $tabla, int $id) use ($pdo): void {
    $pdo->prepare('INSERT IGNORE INTO dato_demo (tabla, id) VALUES (?, ?)')->execute([$tabla, $id]);
};
$anotados = fn (string $tabla): array => array_map('intval', $pdo->query(
    'SELECT id FROM dato_demo WHERE tabla = ' . $pdo->quote($tabla) . ' ORDER BY id'
)->fetchAll(PDO::FETCH_COLUMN));

match ($accion) {
    'cargar' => (function () use ($pdo, $anotar, $anotados): void {
        try {
            cargar($pdo, $anotar);
        } catch (Throwable $e) {
            echo 'No se pudo cargar: ' . $e->getMessage() . ($e instanceof App\Support\ValidationException ? ' ' . json_encode($e->errores, JSON_UNESCAPED_UNICODE) : '') . "\nSe saca lo que se llegó a cargar.\n";
            sacar($pdo, $anotados);
            exit(1);
        }
    })(),
    'sacar'  => sacar($pdo, $anotados),
    'estado' => estado($pdo),
    default  => print("Uso: php bin/demo.php cargar | sacar | estado\n"),
};

function estado(PDO $pdo): void
{
    $filas = $pdo->query('SELECT tabla, COUNT(*) FROM dato_demo GROUP BY tabla')->fetchAll(PDO::FETCH_KEY_PAIR);
    if (!$filas) {
        echo "No hay datos de prueba cargados.\n";
        return;
    }
    foreach ($filas as $t => $n) {
        echo str_pad($t, 24) . $n . "\n";
    }
}

function sacar(PDO $pdo, Closure $anotados): void
{
    $borrar = function (string $tabla, string $sql) use ($pdo, $anotados): void {
        foreach ($anotados($tabla) as $id) {
            try {
                $pdo->prepare($sql)->execute([$id]);
                $pdo->prepare('DELETE FROM dato_demo WHERE tabla = ? AND id = ?')->execute([$tabla, $id]);
            } catch (PDOException $e) {
                echo "No se pudo borrar $tabla #$id (lo usan datos reales): queda.\n";
            }
        }
    };
    // Orden: lo que depende primero. Responsables y reinscripciones se van en cascada.
    $borrar('inscripcion', 'DELETE FROM inscripcion WHERE id = ?');
    $borrar('alumno', 'DELETE FROM alumno WHERE id = ?');
    $borrar('curso', 'DELETE FROM curso WHERE id = ?');
    $borrar('vacante', 'DELETE FROM vacante WHERE periodo_id = ?');
    $borrar('vacante_especialidad', 'DELETE FROM vacante_especialidad WHERE periodo_id = ?');
    $borrar('periodo_inscripcion', 'DELETE FROM periodo_inscripcion WHERE id = ?');
    $quedan = (int) $pdo->query('SELECT COUNT(*) FROM dato_demo')->fetchColumn();
    echo $quedan ? "Listo, salvo $quedan filas que usan datos reales.\n" : "Listo: se sacaron todos los datos de prueba.\n";
}

function cargar(PDO $pdo, Closure $anotar): void
{
    if ((int) $pdo->query('SELECT COUNT(*) FROM dato_demo')->fetchColumn() > 0) {
        exit("Ya hay datos de prueba cargados. Para volver a cargarlos: php bin/demo.php sacar\n");
    }
    $ciclo = (int) date('Y') + 1;
    $hoy = new DateTimeImmutable('today');
    $avisos = [];

    // ---------- períodos del ciclo que viene (abiertos hoy)
    $periodos = [];
    foreach (['primero', 'pase', 'reinscripcion'] as $tipo) {
        $st = $pdo->prepare('SELECT * FROM periodo_inscripcion WHERE tipo = ? AND ciclo_lectivo = ?');
        $st->execute([$tipo, $ciclo]);
        $p = $st->fetch();
        if (!$p) {
            $pdo->prepare('INSERT INTO periodo_inscripcion (tipo, ciclo_lectivo, apertura, cierre) VALUES (?, ?, ?, ?)')
                ->execute([$tipo, $ciclo, $hoy->modify('-10 days')->format('Y-m-d'), $hoy->modify('+45 days')->format('Y-m-d')]);
            $id = (int) $pdo->lastInsertId();
            $anotar('periodo_inscripcion', $id);
            $p = $pdo->query("SELECT * FROM periodo_inscripcion WHERE id = $id")->fetch();
        } elseif (!($p['apertura'] <= $hoy->format('Y-m-d') && $hoy->format('Y-m-d') <= $p['cierre'])) {
            $avisos[] = "El período '$tipo' $ciclo ya existía y hoy no está abierto: cambiale las fechas en Fechas y vacantes para probarlo.";
        }
        $periodos[$tipo] = $p;
    }

    // vacantes y lugares en 4º, solo si el período no tenía
    $vacantes = ['primero' => [1 => 120], 'pase' => [2 => 3, 3 => 2, 4 => 0, 5 => 1, 6 => 1, 7 => 1]];
    foreach ($vacantes as $tipo => $porAnio) {
        $pid = (int) $periodos[$tipo]['id'];
        if (!$pdo->query("SELECT COUNT(*) FROM vacante WHERE periodo_id = $pid")->fetchColumn()) {
            $ins = $pdo->prepare('INSERT INTO vacante (periodo_id, anio, cantidad) VALUES (?, ?, ?)');
            foreach ($porAnio as $anio => $n) {
                $ins->execute([$pid, $anio, $n]);
            }
            $anotar('vacante', $pid);
        }
    }
    $esp = [];
    foreach ($pdo->query('SELECT id, nombre FROM especialidad ORDER BY orden, nombre')->fetchAll() as $e) {
        $esp[$e['nombre']] = (int) $e['id'];
    }
    if (count($esp) < 2) {
        exit("Hacen falta al menos dos especialidades cargadas.\n");
    }
    $nombresEsp = array_keys($esp);
    $prog = $esp['Programación'] ?? $esp[$nombresEsp[0]];
    $otra = fn (int $i) => $esp[$nombresEsp[$i % count($nombresEsp)]];
    $pidRein = (int) $periodos['reinscripcion']['id'];
    if (!$pdo->query("SELECT COUNT(*) FROM vacante_especialidad WHERE periodo_id = $pidRein")->fetchColumn()) {
        $ins = $pdo->prepare('INSERT INTO vacante_especialidad (periodo_id, especialidad_id, cantidad) VALUES (?, ?, ?)');
        foreach ($esp as $id) {
            $ins->execute([$pidRein, $id, $id === $prog ? 2 : 30]); // Programación con 2 lugares: para ver "pedidos de más"
        }
        $anotar('vacante_especialidad', $pidRein);
    }

    // ---------- un curso por año (usa el que haya; si no, crea uno)
    $cursos = [];
    for ($anio = 1; $anio <= 6; $anio++) {
        $id = $pdo->query("SELECT id FROM curso WHERE anio = $anio ORDER BY division LIMIT 1")->fetchColumn();
        if (!$id) {
            $pdo->prepare('INSERT INTO curso (anio, division, turno, especialidad_id) VALUES (?, 9, ?, ?)')
                ->execute([$anio, 'manana', $anio >= 4 ? $prog : null]);
            $id = (int) $pdo->lastInsertId();
            $anotar('curso', $id);
        }
        $cursos[$anio] = (int) $id;
    }

    // ---------- alumnos (contraseña demo1234; DEMO-0001 entra con su DNI y la tiene que cambiar)
    $alumnos = [
        // [anio, nombre, apellido, con datos cargados]
        [1, 'Martina', 'Gómez', true], [1, 'Bruno', 'Sosa', true], [1, 'Ciro', 'Medina', false],
        [2, 'Lola', 'Ríos', true], [2, 'Tomás', 'Acosta', true],
        [3, 'Valentín', 'Herrera', true], [3, 'Julieta', 'Paz', true], [3, 'Facundo', 'Luna', true],
        [3, 'Abril', 'Castro', true], [3, 'Thiago', 'Vera', true], [3, 'Zoe', 'Molina', false],
        [4, 'Joaquín', 'Ruiz', true], [4, 'Catalina', 'Ortiz', true],
        [5, 'Benjamín', 'Silva', true],
        [6, 'Renata', 'Godoy', true], [6, 'Lautaro', 'Benítez', true],
    ];
    $hash = Password::hash('demo1234');
    $ids = [];
    $insAlumno = $pdo->prepare('INSERT INTO alumno (legajo, dni, nombre, apellido, email, domicilio, localidad, telefono, curso_id, password_hash, debe_cambiar_pass)
                                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
    $insResp = $pdo->prepare('INSERT INTO alumno_responsable (alumno_id, nombre, vinculo, dni, telefono, email) VALUES (?, ?, ?, ?, ?, ?)');
    $calles = ['Las Heras 1250', 'Belgrano 431', 'Sarmiento 87', 'San Martín 2010', 'Mitre 645', 'Moreno 1532'];
    foreach ($alumnos as $i => [$anio, $nombre, $apellido, $conDatos]) {
        $n = $i + 1;
        $legajo = sprintf('DEMO-%04d', $n);
        $dni = (string) (90000000 + $n);
        $email = strtolower(strtr($nombre . '.' . $apellido, ['á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u'])) . '@demo.invalid';
        $insAlumno->execute([$legajo, $dni, $nombre, $apellido, $email,
            $conDatos ? $calles[$i % 6] : null, $conDatos ? 'Maquinista Savio' : null, $conDatos ? sprintf('11 5%03d-%04d', 100 + $n, 1000 + $n * 37) : null,
            $cursos[$anio], $n === 1 ? Password::hash($dni) : $hash, $n === 1 ? 1 : 0]);
        $id = (int) $pdo->lastInsertId();
        $anotar('alumno', $id);
        if ($conDatos) {
            $insResp->execute([$id, ['Laura', 'Diego', 'Carina', 'Pablo'][$i % 4] . ' ' . $apellido, $i % 2 ? 'Padre' : 'Madre',
                (string) (30000000 + $n), sprintf('11 6%03d-%04d', 200 + $n, 2000 + $n * 53), null]);
        }
        $ids[$n] = $id;
    }

    // ---------- reinscripciones en distintos estados (por el mismo camino que la web)
    $s = new ReinscripcionService();
    $alumno = fn (int $n) => $pdo->query('SELECT * FROM alumno WHERE id = ' . $ids[$n])->fetch();
    $datos = function (int $n, array $cambios = []) use ($s, $ids): array {
        $d = $s->datosActuales($ids[$n]);
        $entrada = ['sigue' => '1'];
        foreach ($d as $k => $v) {
            if (str_starts_with($k, 'responsable_')) {
                $entrada['responsable'][substr($k, 12)] = $v;
            } else {
                $entrada[$k] = $v;
            }
        }
        return array_replace_recursive($entrada, $cambios);
    };
    $p = $periodos['reinscripcion'];
    $env = fn (int $n, array $entrada) => $s->enviar($alumno($n), $entrada, 'web', null, $p)['id'];
    $completo = ['domicilio' => 'Colectora Este 3400', 'localidad' => 'Maquinista Savio', 'telefono' => '11 4455 6677',
                 'responsable' => ['nombre' => 'Mónica Medina', 'vinculo' => 'Madre', 'dni' => '28111222', 'telefono' => '11 2233 4455', 'email' => 'monica.medina@demo.invalid']];

    $env(1, $datos(1));                                                    // 1º, sin cambios, para confirmar
    $s->guardar($env(2, $datos(2)), ['accion' => 'confirmar'], null);      // 1º, confirmada
    // 3 (Ciro): primera vez, no la hizo
    $env(4, $datos(4, ['telefono' => '11 3999 0001']));                    // 2º, cambió el celular
    $s->guardar($env(5, $datos(5)), ['accion' => 'falta_papel', 'falta_detalle' => 'Libreta sanitaria: falta la firma del médico.',
                                       'falta_hasta' => $hoy->modify('+20 days')->format('Y-m-d')], null);
    $env(6, $datos(6, ['especialidad_id' => $prog, 'especialidad2_id' => $otra(1)]));     // 3º → Programación
    $env(7, $datos(7, ['especialidad_id' => $prog, 'especialidad2_id' => $otra(2)]));
    $s->guardar($env(8, $datos(8, ['especialidad_id' => $prog, 'especialidad2_id' => $otra(1)])),
        ['especialidad_asignada_id' => $prog, 'accion' => 'confirmar'], null);
    $env(9, $datos(9, ['especialidad_id' => $otra(1), 'email' => 'abri.castro@demo.invalid']));
    $env(10, $datos(10, ['especialidad_id' => $otra(2), 'especialidad2_id' => $prog]));
    // 11 (Zoe): 3º, primera vez, no la hizo
    $env(12, ['sigue' => '0']);                                            // 4º, se cambia de escuela
    $env(13, $datos(13, ['responsable' => ['nombre' => 'Ramón Ortiz', 'vinculo' => 'Abuelo', 'dni' => '14555666']]));
    $s->guardar($env(14, $datos(14)), ['accion' => 'confirmar'], null);    // 5º, confirmada
    $env(15, $datos(15));                                                  // 6º, sin cambios
    // 16 (Lautaro): 6º, con datos cargados, no la hizo

    // ---------- inscripciones a 1º y un pase
    $insc = new InscripcionService();
    $resp = fn (string $nombre, string $dni, string $mail) => [['nombre' => $nombre, 'dni' => $dni, 'telefono' => '11 4000 ' . substr($dni, -4), 'email' => $mail, 'vinculo' => 'Madre']];
    $codigos = [];
    $lista = [
        ['primero', null, 'Emma', 'Suárez', '91000001', 'manana', null, null],
        ['primero', null, 'Felipe', 'Domínguez', '91000002', 'tarde', 'falta_papel', 'Certificado de 6º grado: la copia no se lee.'],
        ['primero', null, 'Mía', 'Ramírez', '91000003', 'indistinto', 'aceptada', null],
        ['primero', null, 'Santino', 'Flores', '91000004', 'manana', 'rechazada', null],
        ['pase', 2, 'Olivia', 'Pereyra', '91000005', 'tarde', 'en_revision', null],
    ];
    foreach ($lista as [$tipo, $anio, $nombre, $apellido, $dni, $turno, $estado, $falta]) {
        $r = $insc->crear([
            'tipo' => $tipo, 'anio' => $anio, 'aspirante_nombre' => $nombre, 'aspirante_apellido' => $apellido,
            'aspirante_dni' => $dni, 'aspirante_nacimiento' => $hoy->modify($tipo === 'primero' ? '-12 years' : '-13 years')->format('Y-m-d'),
            'escuela_procedencia' => $tipo === 'pase' ? 'EES Nº 5 (Escobar)' : 'EP Nº 12', 'turno_preferido' => $turno,
            'responsables' => $resp("Madre de $nombre", (string) ((int) $dni - 60000000), strtolower(strtr($nombre, ['á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u'])) . '.familia@demo.invalid'),
        ], $periodos[$tipo]);
        $anotar('inscripcion', $r['id']);
        if ($estado) {
            $pdo->prepare('UPDATE inscripcion SET estado = ?, falta_detalle = ?, falta_hasta = ? WHERE id = ?')
                ->execute([$estado, $falta, $falta ? $hoy->modify('+15 days')->format('Y-m-d') : null, $r['id']]);
            $insc->avisarEstado($r['id']);
        }
        $codigos[] = "$nombre $apellido: código {$r['codigo']}, DNI $dni" . ($estado ? " ($estado)" : ' (nueva)');
    }

    echo "Datos de prueba cargados (ciclo $ciclo).\n\n";
    echo "Reinscripción: entrá a /reinscripcion con contraseña demo1234 y uno de estos legajos, que todavía no la hicieron:\n";
    echo "  DEMO-0011 (3º, elige especialidad), DEMO-0016 (6º, repasa sus datos) o DEMO-0003 (1º, primera vez: carga todo).\n";
    echo "  Para ver una ya mandada: DEMO-0006 (eligió Programación).\n";
    echo "  DEMO-0001 entra con su DNI 90000001 y tiene que cambiar la contraseña.\n";
    echo "Panel: /admin/reinscripciones (Programación tiene 2 lugares y la pidieron 3).\n";
    if ($codigos) {
        echo "\n¿Cómo va mi inscripción? (/inscripcion/estado):\n  " . implode("\n  ", $codigos) . "\n";
    }
    foreach ($avisos as $a) {
        echo "\nAtención: $a\n";
    }
    echo "\nLos correos de prueba van a storage/logs/mail.log (nunca salen). Para sacar todo: php bin/demo.php sacar\n";
}
