<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../../vendor/autoload.php';

/**
 * Servicio para enviar emails del newsletter
 * 
 * Configuración en: app/config/mail.ini
 */
class NewsletterService
{
    private string $host;
    private int $port;
    private string $username;
    private string $password;
    private string $fromName;
    private string $baseUrl;

    public function __construct()
    {
        $this->loadConfig();
    }

    /**
     * Carga la configuración desde mail.ini
     */
    private function loadConfig(): void
    {
        $configPath = __DIR__ . '/../config/mail.ini';
        
        if (!file_exists($configPath)) {
            throw new Exception("Archivo de configuración mail.ini no encontrado");
        }

        $config = parse_ini_file($configPath, true);
        
        $this->host = $config['smtp']['host'] ?? 'smtp.gmail.com';
        $this->port = (int) ($config['smtp']['port'] ?? 465);
        $this->username = $config['smtp']['username'] ?? '';
        $this->password = $config['smtp']['password'] ?? '';
        $this->fromName = $config['smtp']['from_name'] ?? 'EEST N°3';
        $this->baseUrl = $config['site']['base_url'] ?? '';
    }

    /**
     * Envía el newsletter a todos los suscriptores activos
     */
    public function enviarNewsletter(string $tipo, string $titulo, string $contenido, string $url): array
    {
        $suscriptorDAL = new SuscriptorDAL();
        $suscriptores = $suscriptorDAL->getSuscriptoresActivos();

        $enviados = 0;
        $errores = 0;

        foreach ($suscriptores as $suscriptor) {
            try {
                $this->enviarEmail($suscriptor, $tipo, $titulo, $contenido, $url);
                $enviados++;
            } catch (Exception $e) {
                $errores++;
                error_log("Error enviando newsletter a {$suscriptor->getEmail()}: " . $e->getMessage());
            }
        }

        return [
            'enviados' => $enviados,
            'errores' => $errores,
            'total' => count($suscriptores)
        ];
    }

    /**
     * Envía un email individual
     */
    private function enviarEmail(Suscriptor $suscriptor, string $tipo, string $titulo, string $contenido, string $url): bool
    {
        $mail = new PHPMailer(true);

        // Configuración del servidor
        $mail->isSMTP();
        $mail->Host = $this->host;
        $mail->SMTPAuth = true;
        $mail->Username = $this->username;
        $mail->Password = $this->password;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port = $this->port;
        $mail->CharSet = 'UTF-8';

        // Remitente y destinatario
        $mail->setFrom($this->username, $this->fromName);
        $mail->addAddress($suscriptor->getEmail());

        // Asunto según tipo
        $asunto = $tipo === 'noticia' 
            ? "📰 Nueva noticia: {$titulo}" 
            : "📅 Nuevo evento: {$titulo}";

        $mail->Subject = $asunto;

        // Contenido HTML
        $mail->isHTML(true);
        $mail->Body = $this->generarTemplateHTML($tipo, $titulo, $contenido, $url, $suscriptor->getTokenBaja());
        $mail->AltBody = $this->generarTextoPlano($tipo, $titulo, $contenido, $url);

        return $mail->send();
    }

    /**
     * Genera el template HTML del email
     */
    private function generarTemplateHTML(string $tipo, string $titulo, string $contenido, string $url, ?string $tokenBaja): string
    {
        $tipoTexto = $tipo === 'noticia' ? 'noticia' : 'evento';
        $color = $tipo === 'noticia' ? '#3498db' : '#e74c3c';
        $icono = $tipo === 'noticia' ? '📰' : '📅';
        
        // Limpiar HTML y obtener extracto
        $extracto = strip_tags($contenido);
        $extracto = mb_substr($extracto, 0, 300) . (mb_strlen($extracto) > 300 ? '...' : '');
        
        $urlBaja = $this->baseUrl . "/api/newsletter/baja.php?token=" . $tokenBaja;

        return <<<HTML
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body style="margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f4f4;">
    <table role="presentation" style="width: 100%; border-collapse: collapse;">
        <tr>
            <td style="padding: 40px 0;">
                <table role="presentation" style="max-width: 600px; margin: 0 auto; background-color: white; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                    <!-- Header -->
                    <tr>
                        <td style="background-color: {$color}; padding: 30px; text-align: center;">
                            <h1 style="color: white; margin: 0; font-size: 24px;">
                                {$icono} Nueva {$tipoTexto}
                            </h1>
                        </td>
                    </tr>
                    
                    <!-- Contenido -->
                    <tr>
                        <td style="padding: 40px 30px;">
                            <h2 style="color: #333; margin: 0 0 20px 0; font-size: 22px;">{$titulo}</h2>
                            <p style="color: #666; line-height: 1.6; margin: 0 0 25px 0; font-size: 16px;">
                                {$extracto}
                            </p>
                            <table role="presentation" style="margin: 0 auto;">
                                <tr>
                                    <td style="border-radius: 5px; background-color: {$color};">
                                        <a href="{$url}" style="display: inline-block; padding: 15px 30px; color: white; text-decoration: none; font-weight: bold; font-size: 16px;">
                                            Ver {$tipoTexto} completa
                                        </a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    
                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #f8f9fa; padding: 25px 30px; text-align: center; border-top: 1px solid #eee;">
                            <p style="color: #999; font-size: 14px; margin: 0 0 10px 0;">
                                EEST N°3 Eva Perón
                            </p>
                            <p style="margin: 0;">
                                <a href="{$urlBaja}" style="color: #999; font-size: 12px; text-decoration: underline;">
                                    Darme de baja del newsletter
                                </a>
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
HTML;
    }

    /**
     * Genera versión en texto plano del email
     */
    private function generarTextoPlano(string $tipo, string $titulo, string $contenido, string $url): string
    {
        $tipoTexto = $tipo === 'noticia' ? 'noticia' : 'evento';
        $extracto = strip_tags($contenido);
        $extracto = mb_substr($extracto, 0, 300) . (mb_strlen($extracto) > 300 ? '...' : '');

        return <<<TEXT
EEST N°3 Eva Perón - Nueva {$tipoTexto}

{$titulo}

{$extracto}

Ver más: {$url}

---
Para darse de baja del newsletter, visite nuestro sitio web.
TEXT;
    }

    /**
     * Envía newsletter cuando se publica una noticia
     */
    public function notificarNuevaNoticia(Noticia $noticia): array
    {
        $url = $this->baseUrl . "/noticias/ver.php?slug=" . $noticia->getSlug();
        return $this->enviarNewsletter('noticia', $noticia->getTitulo(), $noticia->getContenido(), $url);
    }

    /**
     * Envía newsletter cuando se publica un evento
     */
    public function notificarNuevoEvento(Evento $evento): array
    {
        $url = $this->baseUrl . "/eventos/ver.php?slug=" . $evento->getSlug();
        return $this->enviarNewsletter('evento', $evento->getTitulo(), $evento->getContenido(), $url);
    }

    /**
     * Envía email de bienvenida al suscribirse
     */
    public function enviarEmailBienvenida(Suscriptor $suscriptor): bool
    {
        $mail = new PHPMailer(true);

        // Configuración del servidor
        $mail->isSMTP();
        $mail->Host = $this->host;
        $mail->SMTPAuth = true;
        $mail->Username = $this->username;
        $mail->Password = $this->password;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port = $this->port;
        $mail->CharSet = 'UTF-8';

        // Remitente y destinatario
        $mail->setFrom($this->username, $this->fromName);
        $mail->addAddress($suscriptor->getEmail());

        $mail->Subject = '✅ ¡Suscripción confirmada! - EEST N°3 Eva Perón';

        // Contenido HTML
        $mail->isHTML(true);
        $mail->Body = $this->generarTemplateBienvenida($suscriptor->getTokenBaja());
        $mail->AltBody = $this->generarTextoPlanoBienvenida();

        return $mail->send();
    }

    /**
     * Genera el template HTML del email de bienvenida
     */
    private function generarTemplateBienvenida(?string $tokenBaja): string
    {
        $urlBaja = $this->baseUrl . "/api/newsletter/baja.php?token=" . $tokenBaja;
        $urlSitio = $this->baseUrl;

        return <<<HTML
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body style="margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f4f4;">
    <table role="presentation" style="width: 100%; border-collapse: collapse;">
        <tr>
            <td style="padding: 40px 0;">
                <table role="presentation" style="max-width: 600px; margin: 0 auto; background-color: white; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                    <!-- Header -->
                    <tr>
                        <td style="background-color: #27ae60; padding: 30px; text-align: center;">
                            <h1 style="color: white; margin: 0; font-size: 24px;">
                                ✅ ¡Suscripción confirmada!
                            </h1>
                        </td>
                    </tr>
                    
                    <!-- Contenido -->
                    <tr>
                        <td style="padding: 40px 30px;">
                            <h2 style="color: #333; margin: 0 0 20px 0; font-size: 22px;">¡Bienvenido/a al newsletter!</h2>
                            <p style="color: #666; line-height: 1.6; margin: 0 0 15px 0; font-size: 16px;">
                                Gracias por suscribirte al newsletter de la <strong>EEST N°3 Eva Perón</strong>.
                            </p>
                            <p style="color: #666; line-height: 1.6; margin: 0 0 25px 0; font-size: 16px;">
                                A partir de ahora recibirás en tu correo las últimas noticias y eventos de nuestra institución.
                            </p>
                            <table role="presentation" style="margin: 0 auto;">
                                <tr>
                                    <td style="border-radius: 5px; background-color: #27ae60;">
                                        <a href="{$urlSitio}" style="display: inline-block; padding: 15px 30px; color: white; text-decoration: none; font-weight: bold; font-size: 16px;">
                                            Visitar el sitio web
                                        </a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    
                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #f8f9fa; padding: 25px 30px; text-align: center; border-top: 1px solid #eee;">
                            <p style="color: #999; font-size: 14px; margin: 0 0 10px 0;">
                                EEST N°3 Eva Perón
                            </p>
                            <p style="margin: 0;">
                                <a href="{$urlBaja}" style="color: #999; font-size: 12px; text-decoration: underline;">
                                    Darme de baja del newsletter
                                </a>
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
HTML;
    }

    /**
     * Genera versión en texto plano del email de bienvenida
     */
    private function generarTextoPlanoBienvenida(): string
    {
        return <<<TEXT
EEST N°3 Eva Perón - ¡Suscripción confirmada!

¡Bienvenido/a al newsletter!

Gracias por suscribirte al newsletter de la EEST N°3 Eva Perón.

A partir de ahora recibirás en tu correo las últimas noticias y eventos de nuestra institución.

---
Para darse de baja del newsletter, visite nuestro sitio web.
TEXT;
    }
}
