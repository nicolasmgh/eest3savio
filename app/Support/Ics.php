<?php
declare(strict_types=1);

namespace App\Support;

/**
 * Genera calendarios iCalendar (.ics, RFC 5545) a partir de eventos de la tabla evento.
 * Otros usos (mesas) pasan 'uid' propio y 'url' en vez de 'slug'.
 */
final class Ics
{
    /** @param array<int, array> $eventos */
    public static function calendario(array $eventos, string $nombre, string $baseUrl): string
    {
        $host = parse_url($baseUrl, PHP_URL_HOST) ?: 'eest3';
        $lineas = [
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'PRODID:-//EEST 3 Eva Peron//Agenda//ES',
            'CALSCALE:GREGORIAN',
            'METHOD:PUBLISH',
            'X-WR-CALNAME:' . self::escapar($nombre),
            'X-WR-TIMEZONE:America/Argentina/Buenos_Aires',
        ];
        $ahora = gmdate('Ymd\THis\Z');
        foreach ($eventos as $e) {
            $lineas[] = 'BEGIN:VEVENT';
            $lineas[] = 'UID:' . ($e['uid'] ?? 'evento-' . $e['id']) . '@' . $host;
            $lineas[] = 'DTSTAMP:' . $ahora;
            array_push($lineas, ...self::fechas($e));
            $lineas[] = 'SUMMARY:' . self::escapar($e['titulo']);
            if (!empty($e['descripcion'])) {
                $lineas[] = 'DESCRIPTION:' . self::escapar(strip_tags($e['descripcion']));
            }
            if (!empty($e['lugar'])) {
                $lineas[] = 'LOCATION:' . self::escapar($e['lugar']);
            }
            $lineas[] = 'URL:' . rtrim($baseUrl, '/') . ($e['url'] ?? '/agenda/' . $e['slug']);
            $lineas[] = 'END:VEVENT';
        }
        $lineas[] = 'END:VCALENDAR';

        return implode("\r\n", array_map(self::plegar(...), $lineas)) . "\r\n";
    }

    private static function fechas(array $e): array
    {
        $tz = new \DateTimeZone(date_default_timezone_get());
        $inicio = new \DateTimeImmutable($e['inicio'], $tz);
        $fin = $e['fin'] ? new \DateTimeImmutable($e['fin'], $tz) : null;

        if ($e['todo_el_dia']) {
            // En días completos DTEND es el día siguiente al último (exclusivo).
            $hasta = ($fin ?? $inicio)->modify('+1 day');
            return ['DTSTART;VALUE=DATE:' . $inicio->format('Ymd'), 'DTEND;VALUE=DATE:' . $hasta->format('Ymd')];
        }
        $utc = new \DateTimeZone('UTC');
        $fin ??= $inicio->modify('+1 hour');
        return [
            'DTSTART:' . $inicio->setTimezone($utc)->format('Ymd\THis\Z'),
            'DTEND:' . $fin->setTimezone($utc)->format('Ymd\THis\Z'),
        ];
    }

    private static function escapar(string $t): string
    {
        return str_replace(["\\", ';', ',', "\r\n", "\n", "\r"], ["\\\\", '\;', '\,', '\n', '\n', ''], $t);
    }

    /** Líneas de máximo 75 bytes, sin cortar caracteres UTF-8 a la mitad. */
    private static function plegar(string $linea): string
    {
        if (strlen($linea) <= 75) {
            return $linea;
        }
        preg_match_all('/./su', $linea, $m);
        $partes = [];
        $actual = '';
        $limite = 75;
        foreach ($m[0] as $c) {
            if (strlen($actual) + strlen($c) > $limite) {
                $partes[] = $actual;
                $actual = '';
                $limite = 74; // las continuaciones empiezan con un espacio
            }
            $actual .= $c;
        }
        $partes[] = $actual;
        return implode("\r\n ", $partes);
    }
}
