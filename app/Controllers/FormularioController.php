<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Csrf;
use App\Core\Database;
use App\Core\Request;
use App\Core\Response;
use App\Core\Throttle;
use App\Repositories\ContenidoRepository;
use App\Repositories\Tabla;
use App\Services\InscripcionService;
use App\Support\Mailer;
use App\Support\ValidationException;
use App\Support\Validator;

/**
 * Formularios públicos. Todos tienen CSRF (router), límite de envíos por IP
 * y un campo trampa "sitio_web" que tiene que llegar vacío (los bots lo completan).
 */
final class FormularioController
{
    // ------------------------------------------------------------ contacto

    /**
     * A qué área llega cada motivo de Contacto (el motivo se guarda como asunto). Tiene que
     * coincidir con lo que la vista de Contacto le dice a quien escribe. Sin motivo conocido: Secretaría.
     */
    public const CONTACTO_DESTINOS = [
        'Inscripciones' => 'secretaria',
        'Alumnos y cursada' => 'preceptoria',
        'Certificados y trámites' => 'secretaria',
        'Cooperadora' => 'cooperadora',
        'Prensa e instituciones' => 'direccion',
        'Otro tema' => 'secretaria',
    ];

    public function contacto(): void
    {
        $spam = $this->antiSpam('contacto', 5, 15, [Throttle::email(Request::str('email'))]);
        $d = Validator::validar($_POST, [
            'nombre'  => 'required|string:120',
            'email'   => 'required|email:150',
            'asunto'  => 'required|string:150',
            'mensaje' => 'required|string:5000',
        ]);
        (new Tabla('mensaje_contacto'))->insert($d + ['destino' => self::CONTACTO_DESTINOS[$d['asunto']] ?? 'secretaria']);
        $spam->registrar();

        $destino = (new ContenidoRepository())->config()['contacto_email'] ?? null;
        if ($destino) {
            Mailer::enviar($destino, 'Consulta web: ' . $d['asunto'], "De: {$d['nombre']} <{$d['email']}>\n\n{$d['mensaje']}", $d['email']);
        }
        Response::json(['ok' => true, 'mensaje' => 'Recibimos tu consulta. Te respondemos por mail.'], 201);
    }

    // ------------------------------------------------------------ empresas (la carta de /empresas)

    /** Qué quiere hacer la empresa: [texto en la carta, nexo antes de la especialidad, frase antes del detalle]. */
    public const EMPRESA_MOTIVOS = [
        'visita'   => ['recibir una visita', 'para estudiantes de', 'Nos queda bien'],
        'practica' => ['recibir practicantes', 'de 7º, de', 'Harían'],
        'charla'   => ['dar una charla o demostración', 'para estudiantes de', 'El tema sería'],
        'dona'     => ['donar materiales o equipos', 'para', 'Se trata de'],
    ];

    /**
     * La carta se arma con los huecos completados y se guarda como un mensaje de contacto
     * (asunto "Empresas: …") para Dirección, así llega a la misma bandeja que las consultas.
     */
    public function empresas(): void
    {
        $spam = $this->antiSpam('empresas', 5, 15, [Throttle::email(Request::str('email'))]);
        $d = Validator::validar($_POST, [
            'empresa'      => 'required|string:120',
            'localidad'    => 'required|string:80',
            'rubro'        => 'required|string:150',
            'motivo'       => 'required|in:' . implode(',', array_keys(self::EMPRESA_MOTIVOS)),
            'especialidad' => 'required|string:80',
            'detalle'      => 'string:300',
            'nombre'       => 'required|string:120',
            'email'        => 'required|email:150',
            'telefono'     => 'string:40',
        ]);
        [$quieren, $nexo, $antes] = self::EMPRESA_MOTIVOS[$d['motivo']];

        $carta = "Hola, somos {$d['empresa']} de {$d['localidad']} y nos dedicamos a {$d['rubro']}.\n\n"
            . "Queremos $quieren $nexo {$d['especialidad']}."
            . ($d['detalle'] ? " $antes {$d['detalle']}." : '') . "\n\n"
            . "Pueden escribirle a {$d['nombre']} a {$d['email']}"
            . ($d['telefono'] ? " o llamar al {$d['telefono']}" : '') . '.';
        $asunto = 'Empresas: ' . $quieren;

        (new Tabla('mensaje_contacto'))->insert([
            'nombre' => $d['nombre'],
            'empresa' => $d['empresa'],
            'email' => $d['email'],
            'asunto' => $asunto,
            'mensaje' => $carta,
            'destino' => 'direccion',
        ]);
        $spam->registrar();

        $destino = (new ContenidoRepository())->config()['contacto_email'] ?? null;
        if ($destino) {
            Mailer::enviar($destino, $asunto . ' (' . $d['empresa'] . ')', $carta, $d['email']);
        }
        Response::json(['ok' => true, 'mensaje' => 'Nos llegó tu carta.'], 201);
    }

    // ------------------------------------------------------------ sugerencias (anónimas)

    public function sugerenciaForm(): void
    {
        // ?desde=/ruta (o el Referer) completa "¿En qué página?".
        $desde = Request::query('desde') ?: (string) parse_url($_SERVER['HTTP_REFERER'] ?? '', PHP_URL_PATH);
        Response::vista('sitio/sugerencias', [
            'csrf'   => Csrf::token(),
            'desde'  => substr($desde, 0, 255),
            'config' => (new ContenidoRepository())->config(),
        ]);
    }

    /**
     * Anónima por defecto: no se guarda IP ni nada de quien la manda. Solo si destilda
     * "Enviar de forma anónima" (anonima=0) se guarda el email, para poder responderle.
     */
    public function sugerencia(): void
    {
        $spam = $this->antiSpam('sugerencia', 10);
        $d = Validator::validar($_POST, [
            'tipo'       => 'required|in:sugerencia,error',
            'texto'      => 'required|string:5000',
            'url_origen' => 'string:255',
            'anonima'    => 'bool:1',
            'email'      => 'email:150',
        ]);
        if ($d['anonima']) {
            $d['email'] = null;
        } elseif ($d['email'] === null) {
            throw ValidationException::campo('email', 'Dejanos un email para responderte, o marcá "Enviar de forma anónima".');
        }
        unset($d['anonima']);
        // Solo la ruta interna (sin dominio ni parámetros) para no guardar datos de más.
        $d['url_origen'] = $d['url_origen'] ? (parse_url($d['url_origen'], PHP_URL_PATH) ?: null) : null;
        (new Tabla('sugerencia'))->insert($d);
        $spam->registrar();
        Response::json(['ok' => true, 'mensaje' => '¡Gracias! Lo vamos a revisar.'], 201);
    }

    // ------------------------------------------------------------ suscripción por mail (doble opt-in)

    public function suscribir(): void
    {
        $spam = $this->antiSpam('suscripcion', 5, 15, [Throttle::email(Request::str('email'))]);
        $d = Validator::validar($_POST, ['email' => 'required|email:150', 'noticias' => 'bool:1', 'eventos' => 'bool:1']);
        if (!$d['noticias'] && !$d['eventos']) {
            throw ValidationException::campo('noticias', 'Elegí noticias, eventos o ambos.');
        }

        $st = Database::pdo()->prepare('SELECT * FROM suscripcion WHERE email = ?');
        $st->execute([$d['email']]);
        $existente = $st->fetch();

        if (!$existente) {
            $token = bin2hex(random_bytes(32));
            (new Tabla('suscripcion'))->insert($d + ['token' => $token]);
            $this->mailConfirmacion($d['email'], $token);
        } elseif (!$existente['confirmada']) {
            (new Tabla('suscripcion'))->update((int) $existente['id'], ['noticias' => $d['noticias'], 'eventos' => $d['eventos']]);
            $this->mailConfirmacion($d['email'], $existente['token']);
        } else {
            // Ya confirmada: suma lo nuevo (ej. tenía solo eventos y ahora pide noticias) y le avisa por
            // correo, así el "Revisá tu correo" de la pantalla no queda sin mail.
            (new Tabla('suscripcion'))->update((int) $existente['id'], [
                'noticias' => max((int) $existente['noticias'], $d['noticias']),
                'eventos' => max((int) $existente['eventos'], $d['eventos']),
            ]);
            $this->mailYaSuscripto($d['email'], $existente['token']);
        }
        $spam->registrar();
        // Misma respuesta siempre: no revela si el mail ya estaba suscripto.
        Response::json(['ok' => true, 'mensaje' => 'Te mandamos un mail para confirmar la suscripción.']);
    }

    // Las tres pantallas del enlace del mail (diseño "Suscripcion"). Un token que no existe
    // (incompleto o de alguien que ya se dio de baja) muestra "Este enlace ya no sirve".

    public function confirmar(string $token): void
    {
        $s = $this->porToken($token) ?? $this->suscripcionVista('vencido', null, 404);
        (new Tabla('suscripcion'))->update((int) $s['id'], ['confirmada' => 1]);
        $this->suscripcionVista('confirmada', $s);
    }

    /** GET: "¿Dejamos de escribirte?" (no da de baja solo: algunos lectores de mail abren los enlaces). */
    public function bajaForm(string $token): void
    {
        $s = $this->porToken($token) ?? $this->suscripcionVista('vencido', null, 404);
        $this->suscripcionVista('baja', $s);
    }

    public function baja(string $token): void
    {
        $s = $this->porToken($token) ?? $this->suscripcionVista('vencido', null, 404);
        (new Tabla('suscripcion'))->delete((int) $s['id']);
        $this->suscripcionVista('bajaLista', $s);
    }

    private function suscripcionVista(string $caso, ?array $s, int $status = 200): never
    {
        Response::vista('sitio/suscripcion', [
            'caso' => $caso,
            'email' => $s['email'] ?? null,
            'token' => $s['token'] ?? null,
            'csrf' => Csrf::token(),
            'soloEventos' => $s && !$s['noticias'],
            'config' => (new ContenidoRepository())->config(),
        ], $status);
    }

    // ------------------------------------------------------------ inscripción online

    public function inscripcionForm(): void
    {
        $c = new ContenidoRepository();
        Response::vista('sitio/inscripcion', [
            'periodos'       => $c->periodosVigentes(),
            'especialidades' => $c->especialidades(),
            'csrf'           => Csrf::token(),
            'config'         => $c->config(),
            'reglas'         => ['pase_hasta_anio' => \App\Services\ReglasInscripcion::int('pase_hasta_anio'),
                                 'papeles' => \App\Services\ReglasInscripcion::lista('inscripcion_papeles')],
        ]);
    }

    /** ¿Cómo va mi inscripción?: el formulario (número + DNI) manda a POST /inscripcion/consultar. */
    public function estadoForm(): void
    {
        \App\Controllers\ReinscripcionController::mostrar('sitio/inscripcion-estado', [
            'codigo' => substr(Request::query('codigo'), 0, 12),
            'csrf'   => Csrf::token(),
            'config' => (new ContenidoRepository())->config(),
        ]);
    }

    public function inscribir(): void
    {
        // 5 por hora por DNI del chico (20 por navegador); por conexión, el tope alto de config
        $spam = $this->antiSpam('inscripcion', 5, 60, [Throttle::dni(Request::str('dni'))]);
        $r = (new InscripcionService())->crear($_POST);
        $spam->registrar();
        Response::json(['ok' => true, 'codigo' => $r['codigo']], 201);
    }

    public function consultarInscripcion(): void
    {
        // cuenta toda consulta (también las que no encuentran nada): 10 por número de trámite,
        // 40 por navegador, y el tope alto por conexión contra el que prueba números
        $throttle = Throttle::formulario('consulta-inscripcion', 10, 15, ['codigo:' . strtoupper(Request::str('codigo'))]);
        if ($throttle->bloqueado()) {
            Response::json(['error' => 'Demasiadas consultas. Probá en unos minutos.'], 429);
        }
        $throttle->registrar();
        $estado = (new InscripcionService())->estado(Request::str('codigo'), Request::str('dni'));
        $estado ?? Response::json(['error' => 'No encontramos una inscripción con ese código y DNI.'], 404);
        Response::datos($estado);
    }

    // ------------------------------------------------------------ auxiliares

    /** Corta bots y exceso de envíos. Cuenta solo los envíos que se guardaron (los errores de tipeo no suman). */
    /** @param list<string> $personas claves de persona (ver Throttle::formulario) */
    private function antiSpam(string $form, int $max = 5, int $minutos = 15, array $personas = []): Throttle
    {
        if (Request::str('sitio_web') !== '') {
            Response::json(['ok' => true], 201); // bot: se hace como que salió bien
        }
        $t = Throttle::formulario($form, $max, $minutos, $personas);
        if ($t->bloqueado()) {
            Response::json(['error' => 'Mandaste muchos envíos seguidos. Probá en unos minutos.'], 429);
        }
        return $t;
    }

    private function porToken(string $token): ?array
    {
        if (!preg_match('/^[a-f0-9]{64}$/', $token)) {
            return null;
        }
        $st = Database::pdo()->prepare('SELECT * FROM suscripcion WHERE token = ?');
        $st->execute([$token]);
        return $st->fetch() ?: null;
    }

    private function mailYaSuscripto(string $email, string $token): void
    {
        $base = url_sitio();
        Mailer::enviar($email, 'Ya estás suscripto — EEST Nº 3',
            "Este correo ya recibe las novedades de la escuela, así que no hace falta confirmar nada.\n\n"
            . "Si no fuiste vos, ignorá este mail.\nPara darte de baja en cualquier momento: $base/suscripcion/baja/$token");
    }

    private function mailConfirmacion(string $email, string $token): void
    {
        $base = url_sitio();
        Mailer::enviar($email, 'Confirmá tu suscripción — EEST Nº 3',
            "Para recibir novedades de la escuela, confirmá acá:\n$base/suscripcion/confirmar/$token\n\n"
            . "Si no fuiste vos, ignorá este mail.\nPara darte de baja en cualquier momento: $base/suscripcion/baja/$token");
    }
}
