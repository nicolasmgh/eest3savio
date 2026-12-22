<?php
declare(strict_types=1);

namespace App\Support;

use RuntimeException;

/**
 * Cliente SMTP mínimo (sin dependencias): TLS implícito (465) o STARTTLS (587),
 * AUTH PLAIN/LOGIN y verificación del certificado del servidor. La conexión se
 * reusa entre mails de un mismo pedido (p. ej. avisos a varios suscriptores).
 */
final class Smtp
{
    /** @var resource|null */
    private $socket = null;

    public function __construct(
        private readonly string $host,
        private readonly int $puerto,
        private readonly string $cifrado,   // tls (STARTTLS) | ssl (TLS implícito) | none
        private readonly string $usuario,
        private readonly string $clave,
        private readonly int $timeout = 15,
    ) {
    }

    public function __destruct()
    {
        $this->cerrar();
    }

    /** @param list<string> $destinatarios */
    public function enviar(string $remitente, array $destinatarios, string $mensaje): void
    {
        try {
            $this->conectar();
            $this->comando('MAIL FROM:<' . $remitente . '>', 250);
            foreach ($destinatarios as $d) {
                $this->comando('RCPT TO:<' . $d . '>', [250, 251]);
            }
            $this->comando('DATA', 354);
            // Fin de línea CRLF y "dot-stuffing" (RFC 5321 4.5.2).
            $cuerpo = preg_replace('/\r\n|\r|\n/', "\r\n", $mensaje);
            $cuerpo = preg_replace('/^\./m', '..', $cuerpo);
            $this->escribir(rtrim($cuerpo, "\r\n") . "\r\n.\r\n");
            $this->leer(250);
        } catch (RuntimeException $e) {
            $this->cerrar(false);
            throw $e;
        }
    }

    public function cerrar(bool $avisar = true): void
    {
        if ($this->socket) {
            if ($avisar) {
                @fwrite($this->socket, "QUIT\r\n");
            }
            @fclose($this->socket);
        }
        $this->socket = null;
    }

    private function conectar(): void
    {
        if ($this->socket) {
            try {
                $this->comando('RSET', 250);
                return;
            } catch (RuntimeException) {
                $this->cerrar(false);   // se cortó: se vuelve a conectar
            }
        }

        $contexto = stream_context_create(['ssl' => [
            'peer_name' => $this->host,
            'verify_peer' => true,
            'verify_peer_name' => true,
            'allow_self_signed' => false,
        ]]);
        $esquema = $this->cifrado === 'ssl' ? 'ssl' : 'tcp';
        $s = @stream_socket_client("$esquema://{$this->host}:{$this->puerto}", $errno, $error, $this->timeout, STREAM_CLIENT_CONNECT, $contexto);
        if (!$s) {
            throw new RuntimeException("No se pudo conectar a {$this->host}:{$this->puerto} ($error)");
        }
        stream_set_timeout($s, $this->timeout);
        $this->socket = $s;

        $this->leer(220);
        $capacidades = $this->ehlo();

        if ($this->cifrado === 'tls') {
            if (!preg_match('/^STARTTLS\b/mi', $capacidades)) {
                throw new RuntimeException('El servidor no ofrece STARTTLS');
            }
            $this->comando('STARTTLS', 220);
            $metodo = STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT | STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT;
            if (@stream_socket_enable_crypto($s, true, $metodo) !== true) {
                throw new RuntimeException('Falló el TLS con el servidor (¿certificado inválido?)');
            }
            $capacidades = $this->ehlo();
        }

        if ($this->usuario !== '') {
            if (!preg_match('/^AUTH[ =](.*)$/mi', $capacidades, $m)) {
                throw new RuntimeException('El servidor no ofrece AUTH');
            }
            if (stripos($m[1], 'PLAIN') !== false) {
                $this->comando('AUTH PLAIN ' . base64_encode("\0{$this->usuario}\0{$this->clave}"), 235, true);
            } else {
                $this->comando('AUTH LOGIN', 334);
                $this->comando(base64_encode($this->usuario), 334, true);
                $this->comando(base64_encode($this->clave), 235, true);
            }
        }
    }

    private function ehlo(): string
    {
        $dominio = parse_url((string) \App\Core\Env::get('APP_URL', ''), PHP_URL_HOST) ?: 'localhost';
        return $this->comando('EHLO ' . $dominio, 250);
    }

    /** @param int|list<int> $esperado */
    private function comando(string $linea, int|array $esperado, bool $secreto = false): string
    {
        $this->escribir($linea . "\r\n");
        return $this->leer($esperado, $secreto ? '(credenciales)' : $linea);
    }

    private function escribir(string $datos): void
    {
        while ($datos !== '') {
            $n = @fwrite($this->socket, $datos);
            if ($n === false || $n === 0) {
                throw new RuntimeException('Se cortó la conexión con el servidor de correo');
            }
            $datos = substr($datos, $n);
        }
    }

    /** Lee una respuesta (posiblemente multilínea) y valida su código. */
    private function leer(int|array $esperado, string $despuesDe = 'conexión'): string
    {
        $respuesta = '';
        while (($linea = fgets($this->socket, 1024)) !== false) {
            $respuesta .= $linea;
            if (strlen($linea) < 4 || $linea[3] !== '-') {
                break;
            }
        }
        if ($respuesta === '') {
            throw new RuntimeException("Sin respuesta del servidor de correo tras $despuesDe");
        }
        $codigo = (int) substr($respuesta, 0, 3);
        if (!in_array($codigo, (array) $esperado, true)) {
            throw new RuntimeException("SMTP respondió \"" . trim($respuesta) . "\" a $despuesDe");
        }
        // Sin el código: una capacidad por línea (para EHLO).
        return preg_replace('/^\d{3}[ -]/m', '', $respuesta);
    }
}
