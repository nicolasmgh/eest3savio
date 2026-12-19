<?php
declare(strict_types=1);

namespace App\Support;

use App\Core\Env;

/**
 * Envío de mails. MAIL_DRIVER=log (por defecto) los escribe en storage/logs/mail.log
 * para probar sin servidor de correo; MAIL_DRIVER=mail usa mail() de PHP.
 * Cuando haya hosting se puede sumar SMTP (p. ej. symfony/mailer) sin tocar a quien lo llama.
 */
final class Mailer
{
    public static function enviar(string $para, string $asunto, string $texto): bool
    {
        $desde = Env::get('MAIL_FROM', 'no-responder@localhost');
        $para = str_replace(["\r", "\n"], '', $para);
        $asunto = str_replace(["\r", "\n"], ' ', $asunto);

        if (Env::get('MAIL_DRIVER', 'log') === 'mail') {
            $headers = [
                'From' => $desde,
                'Content-Type' => 'text/plain; charset=utf-8',
                'MIME-Version' => '1.0',
            ];
            return mail($para, '=?UTF-8?B?' . base64_encode($asunto) . '?=', $texto, $headers);
        }

        $entrada = sprintf("[%s] Para: %s | Asunto: %s\n%s\n---\n", date('c'), $para, $asunto, $texto);
        return file_put_contents(BASE_PATH . '/storage/logs/mail.log', $entrada, FILE_APPEND | LOCK_EX) !== false;
    }
}
