<?php
declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Database;
use App\Core\Request;
use App\Core\Response;
use App\Repositories\Tabla;
use App\Support\Validator;

/**
 * Panel · Mensajes → Contacto y empresas (AdminMensajes): lo que llega por /contacto y /empresas.
 * Lista a la izquierda y el mensaje abierto a la derecha; filtros por estado, área y tema.
 * Responder es por correo (mailto); acá se marca respondido, se pasa a otra área o se borra.
 */
final class MensajesController
{
    /** Áreas que reciben mensajes (las mismas que muestra Contacto). */
    public const DESTINOS = ['direccion' => 'Dirección', 'secretaria' => 'Secretaría', 'preceptoria' => 'Preceptoría', 'cooperadora' => 'Cooperadora'];

    /** Temas del filtro: los motivos de Contacto y las cartas de empresas. */
    public const TEMAS = ['Inscripciones', 'Alumnos y cursada', 'Certificados y trámites', 'Cooperadora', 'Prensa e instituciones', 'Otro tema', 'Empresas'];

    private Tabla $tabla;

    public function __construct()
    {
        $this->tabla = new Tabla('mensaje_contacto');
    }

    public function listar(): void
    {
        $ver = in_array(Request::query('ver'), ['respondidos', 'todos'], true) ? Request::query('ver') : 'pendientes';
        $destino = array_key_exists(Request::query('destino'), self::DESTINOS) ? Request::query('destino') : '';
        $tema = in_array(Request::query('tema'), self::TEMAS, true) ? Request::query('tema') : '';

        $where = ['1'];
        $params = [];
        if ($ver !== 'todos') {
            $where[] = $ver === 'pendientes' ? 'respondido_en IS NULL' : 'respondido_en IS NOT NULL';
        }
        if ($destino !== '') {
            $where[] = 'destino = ?';
            $params[] = $destino;
        }
        if ($tema === 'Empresas') {
            $where[] = "asunto LIKE 'Empresas:%'";
        } elseif ($tema !== '') {
            $where[] = 'asunto = ?';
            $params[] = $tema;
        }
        $st = Database::pdo()->prepare('SELECT * FROM mensaje_contacto WHERE ' . implode(' AND ', $where) . ' ORDER BY creado_en DESC LIMIT 300');
        $st->execute($params);
        $lista = $st->fetchAll();

        // El que se abre: el pedido (?id=) si está en la lista; si no, el primero. Abrirlo a pedido lo marca leído.
        $pedido = (int) Request::query('id');
        $abierto = array_values(array_filter($lista, fn ($m) => (int) $m['id'] === $pedido))[0] ?? $lista[0] ?? null;
        if ($abierto && (int) $abierto['id'] === $pedido && !$abierto['leido']) {
            $this->tabla->update($pedido, ['leido' => 1]);
            $abierto['leido'] = 1;
            foreach ($lista as &$m) {
                if ((int) $m['id'] === $pedido) {
                    $m['leido'] = 1;
                }
            }
            unset($m);
        }

        Response::vista('admin/mensajes', [
            'lista' => $lista,
            'abierto' => $abierto,
            'ver' => $ver,
            'destino' => $destino,
            'tema' => $tema,
            'filtrado' => $destino !== '' || $tema !== '',
        ]);
    }

    /** Acciones sobre un mensaje: respondido / pendiente, leído / sin leer, pasar a otra área. */
    public function accion(string $id): void
    {
        $m = $this->tabla->find((int) $id) ?? Response::noEncontrado();
        $d = Validator::validar($_POST, [
            'accion' => 'required|in:respondido,pendiente,leido,sin_leer,pasar',
            'destino' => 'in:' . implode(',', array_keys(self::DESTINOS)),
        ]);
        $cambios = match ($d['accion']) {
            'respondido' => ['respondido_en' => date('Y-m-d H:i:s'), 'leido' => 1],
            'pendiente' => ['respondido_en' => null],
            'leido' => ['leido' => 1],
            'sin_leer' => ['leido' => 0],
            'pasar' => ['destino' => $d['destino'] ?? $m['destino']],
        };
        $this->tabla->update((int) $m['id'], $cambios);
        Response::json(['ok' => true]);
    }

    public function borrar(string $id): void
    {
        $m = $this->tabla->find((int) $id) ?? Response::noEncontrado();
        $this->tabla->delete((int) $m['id']);
        Response::json(['ok' => true]);
    }
}
