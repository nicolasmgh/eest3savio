<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\Database;
use App\Support\Mailer;

/**
 * Avisos por mail a los suscriptores confirmados cuando se publica una noticia
 * o se carga un evento. Cada mail lleva su link de baja.
 * Se manda en el mismo request: con pocos suscriptores alcanza. Si con SMTP real
 * se vuelve lento, pasarlo a una cola con un cron (bin/), sin cambiar a quién lo llama.
 */
final class AvisoService
{
    public function noticiaPublicada(int $id): int
    {
        $st = Database::pdo()->prepare("SELECT titulo, slug, bajada FROM noticia WHERE id = ? AND estado = 'publicada'");
        $st->execute([$id]);
        $n = $st->fetch() ?: null;
        if (!$n) {
            return 0;
        }
        $texto = $n['titulo'] . "\n\n" . ($n['bajada'] ? $n['bajada'] . "\n\n" : '')
            . 'Leela completa: ' . $this->base() . '/noticias/' . $n['slug'];
        return $this->enviar('noticias', 'Nueva noticia: ' . $n['titulo'], $texto);
    }

    public function eventoNuevo(int $id): int
    {
        $st = Database::pdo()->prepare('SELECT titulo, slug, inicio, todo_el_dia, lugar FROM evento WHERE id = ? AND COALESCE(fin, inicio) >= NOW()');
        $st->execute([$id]);
        $e = $st->fetch() ?: null;
        if (!$e) {
            return 0; // eventos pasados no se avisan
        }
        $cuando = (new \DateTimeImmutable($e['inicio']))->format($e['todo_el_dia'] ? 'd/m/Y' : 'd/m/Y H:i');
        $texto = $e['titulo'] . "\nCuándo: $cuando" . ($e['lugar'] ? "\nDónde: {$e['lugar']}" : '') . "\n\n"
            . 'Más info: ' . $this->base() . '/agenda/' . $e['slug'] . "\n"
            . 'Agregalo a tu calendario: ' . $this->base() . '/agenda/' . $e['slug'] . '.ics';
        return $this->enviar('eventos', 'Agenda: ' . $e['titulo'], $texto);
    }

    /** @param 'noticias'|'eventos' $columna */
    private function enviar(string $columna, string $asunto, string $texto): int
    {
        $subs = Database::pdo()
            ->query("SELECT email, token FROM suscripcion WHERE confirmada = 1 AND $columna = 1")
            ->fetchAll();
        foreach ($subs as $s) {
            Mailer::enviar($s['email'], $asunto, $texto
                . "\n\n--\nRecibís este mail porque te suscribiste a las novedades de la EEST Nº 3.\n"
                . 'Darte de baja: ' . $this->base() . '/suscripcion/baja/' . $s['token']);
        }
        return count($subs);
    }

    private function base(): string
    {
        return rtrim((require BASE_PATH . '/config/app.php')['url'] ?: 'http://localhost:8000', '/');
    }
}
