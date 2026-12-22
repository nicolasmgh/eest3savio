<?php
declare(strict_types=1);

namespace App\Support;

use App\Core\Env;
use Throwable;

/**
 * Envío de mails de texto. Según MAIL_DRIVER:
 *  - log  (por defecto): los escribe en storage/logs/mail.log, para probar sin servidor.
 *  - smtp: los manda por SMTP con los datos MAIL_HOST, MAIL_PORT, MAIL_ENCRYPTION,
 *          MAIL_USERNAME y MAIL_PASSWORD del .env.
 *  - mail: mail() de PHP (si el hosting lo tiene configurado).
 * Nunca corta el pedido: si falla, lo deja en storage/logs/php-error.log y devuelve false.
 */
final class Mailer
{
    private static ?Smtp $smtp = null;

    public static function enviar(string $para, string $asunto, string $texto, ?string $responderA = null): bool
    {
        $para = trim(str_replace(["\r", "\n"], '', $para));
        $asunto = trim(str_replace(["\r", "\n"], ' ', $asunto));
        $desde = trim(str_replace(["\r", "\n"], '', Env::get('MAIL_FROM', 'no-responder@localhost')));
        $nombre = trim(str_replace(["\r", "\n", '"'], ['', '', "'"], Env::get('MAIL_FROM_NAME', 'EEST Nº 3')));
        if ($responderA !== null) {
            $responderA = trim(str_replace(["\r", "\n"], '', $responderA));
            $responderA = filter_var($responderA, FILTER_VALIDATE_EMAIL) ? $responderA : null;
        }
        if (!filter_var($para, FILTER_VALIDATE_EMAIL)) {
            error_log("Mailer: destinatario inválido ($para)");
            return false;
        }

        // Direcciones de prueba (datos de demo): nunca salen, van al log.
        $driver = preg_match('/\.(invalid|test|example)$|@example\.(com|org|net)$/i', $para) ? 'log' : Env::get('MAIL_DRIVER', 'log');
        try {
            return match ($driver) {
                'smtp' => self::porSmtp($desde, $para, self::armar($desde, $nombre, $para, $asunto, $texto, $responderA)),
                'mail' => self::porMail($desde, $nombre, $para, $asunto, $texto, $responderA),
                default => self::aLog($para, $asunto, $texto, $responderA),
            };
        } catch (Throwable $e) {
            error_log('Mailer: no se pudo mandar "' . $asunto . '" a ' . $para . ': ' . $e->getMessage());
            return false;
        }
    }

    /** Mensaje completo (cabeceras + cuerpo) listo para DATA. */
    public static function armar(string $desde, string $nombre, string $para, string $asunto, string $texto, ?string $responderA = null): string
    {
        $dominio = substr(strrchr($desde, '@') ?: '@localhost', 1);
        $cabeceras = [
            'Date' => date(DATE_RFC2822),
            'From' => self::codificar($nombre) . ' <' . $desde . '>',
            'To' => $para,
            'Subject' => self::codificar($asunto),
            'Message-ID' => '<' . bin2hex(random_bytes(12)) . '@' . $dominio . '>',
            'MIME-Version' => '1.0',
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Content-Transfer-Encoding' => 'quoted-printable',
        ];
        if ($responderA) {
            $cabeceras['Reply-To'] = $responderA;
        }
        $salida = '';
        foreach ($cabeceras as $k => $v) {
            $salida .= "$k: $v\r\n";
        }
        $texto = preg_replace('/\r\n|\r|\n/', "\r\n", $texto);
        return $salida . "\r\n" . quoted_printable_encode($texto) . "\r\n";
    }

    /** Encoded-word (RFC 2047) en trozos de hasta 75 caracteres, sin cortar letras. */
    private static function codificar(string $texto): string
    {
        if (!preg_match('/[^\x20-\x7E]/', $texto)) {
            return $texto;
        }
        $partes = [];
        $actual = '';
        foreach (preg_split('//u', $texto, -1, PREG_SPLIT_NO_EMPTY) as $letra) {
            if (strlen($actual . $letra) > 39) {   // 39 bytes → 52 en base64 + 12 de "=?UTF-8?B??=": entra en 78 con "Subject: "
                $partes[] = $actual;
                $actual = '';
            }
            $actual .= $letra;
        }
        $partes[] = $actual;
        return implode("\r\n ", array_map(fn ($p) => '=?UTF-8?B?' . base64_encode($p) . '?=', $partes));
    }

    private static function porSmtp(string $desde, string $para, string $mensaje): bool
    {
        self::$smtp ??= new Smtp(
            Env::get('MAIL_HOST', ''),
            (int) Env::get('MAIL_PORT', '587'),
            strtolower(Env::get('MAIL_ENCRYPTION', 'tls')),
            Env::get('MAIL_USERNAME', ''),
            Env::get('MAIL_PASSWORD', ''),
        );
        self::$smtp->enviar($desde, [$para], $mensaje);
        return true;
    }

    private static function porMail(string $desde, string $nombre, string $para, string $asunto, string $texto, ?string $responderA): bool
    {
        $headers = [
            'From' => self::codificar($nombre) . ' <' . $desde . '>',
            'Content-Type' => 'text/plain; charset=UTF-8',
            'MIME-Version' => '1.0',
        ];
        if ($responderA) {
            $headers['Reply-To'] = $responderA;
        }
        return mail($para, self::codificar($asunto), $texto, $headers);
    }

    private static function aLog(string $para, string $asunto, string $texto, ?string $responderA): bool
    {
        $extra = $responderA ? " | Responder a: $responderA" : '';
        $entrada = sprintf("[%s] Para: %s | Asunto: %s%s\n%s\n---\n", date('c'), $para, $asunto, $extra, $texto);
        return file_put_contents(BASE_PATH . '/storage/logs/mail.log', $entrada, FILE_APPEND | LOCK_EX) !== false;
    }
}
