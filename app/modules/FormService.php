<?php
/**
 * Servicio de Procesamiento de Formularios
 * 
 * Procesa los formularios públicos y envía notificaciones por email.
 * 
 * @package EEST3Savio
 * @subpackage Modules
 */

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

class FormService
{
    /** @var string Email de destino para las notificaciones */
    private string $destinationEmail;
    
    /** @var string Nombre del remitente */
    private string $fromName;
    
    /** @var PHPMailer Instancia del mailer */
    private PHPMailer $mailer;
    
    /** @var array Configuración SMTP */
    private array $smtpConfig;
    
    /**
     * Constructor
     * 
     * @param string|null $destinationEmail Email donde enviar notificaciones
     */
    public function __construct(?string $destinationEmail = null)
    {
        $configPath = __DIR__ . '/../config/mail.ini';
        
        if (!file_exists($configPath)) {
            throw new Exception('Archivo de configuración de mail no encontrado');
        }
        
        $config = parse_ini_file($configPath, true);
        
        $this->smtpConfig = $config['smtp'];
        $this->fromName = $config['smtp']['from_name'] ?? 'EEST N°3 Eva Perón';
        $this->destinationEmail = $destinationEmail ?? $config['smtp']['username'];
        
        $this->initMailer();
    }
    
    /**
     * Inicializa PHPMailer
     */
    private function initMailer(): void
    {
        $this->mailer = new PHPMailer(true);
        
        $this->mailer->isSMTP();
        $this->mailer->Host = $this->smtpConfig['host'];
        $this->mailer->SMTPAuth = true;
        $this->mailer->Username = $this->smtpConfig['username'];
        $this->mailer->Password = $this->smtpConfig['password'];
        $this->mailer->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $this->mailer->Port = (int)$this->smtpConfig['port'];
        $this->mailer->CharSet = 'UTF-8';
        
        $this->mailer->setFrom(
            $this->smtpConfig['username'],
            $this->fromName
        );
    }
    
    /**
     * Procesa formulario de inscripción a la escuela
     * 
     * @param array $data Datos validados del formulario
     * @return array ['success' => bool, 'message' => string]
     */
    public function processInscripcionEscuela(array $data): array
    {
        $subject = 'Nueva Pre-inscripción a la Escuela';
        
        $body = $this->buildEmailBody('Inscripción a la Escuela', [
            'Datos del Estudiante' => [
                'Nombre' => $data['nombre'] ?? '',
                'Apellido' => $data['apellido'] ?? '',
                'DNI' => $data['dni'] ?? '',
                'Fecha de Nacimiento' => $data['fechaNacimiento'] ?? '',
                'Sexo' => $data['sexo'] ?? '',
                'Curso' => $data['curso'] ?? ''
            ],
            'Datos del Tutor' => [
                'Nombre completo' => $data['nombreTutor'] ?? '',
                'DNI' => $data['dniTutor'] ?? '',
                'Email' => $data['email'] ?? '',
                'Teléfono' => $data['telefono'] ?? ''
            ],
            'Comentarios' => $data['comentarios'] ?? 'Sin comentarios'
        ]);
        
        return $this->sendNotification($subject, $body, $data['email'] ?? null);
    }
    
    /**
     * Procesa formulario de inscripción a previas
     * 
     * @param array $data Datos validados del formulario
     * @return array ['success' => bool, 'message' => string]
     */
    public function processInscripcionPrevias(array $data): array
    {
        $subject = 'Nueva Inscripción a Materias Previas';
        
        $body = $this->buildEmailBody('Inscripción a Previas', [
            'Datos del Estudiante' => [
                'Nombre' => $data['nombre'] ?? '',
                'Apellido' => $data['apellido'] ?? '',
                'DNI' => $data['dni'] ?? '',
                'Curso actual' => $data['curso'] ?? '',
                'Especialidad' => $data['especialidad'] ?? '',
                'Materias a rendir' => $data['materias'] ?? ''
            ],
            'Datos de Contacto' => [
                'Email' => $data['email'] ?? '',
                'Teléfono' => $data['telefono'] ?? ''
            ],
            'Comentarios' => $data['comentarios'] ?? 'Sin comentarios'
        ]);
        
        return $this->sendNotification($subject, $body, $data['email'] ?? null);
    }
    
    /**
     * Procesa formulario de autorización
     * 
     * @param array $data Datos validados del formulario
     * @return array ['success' => bool, 'message' => string]
     */
    public function processAutorizacion(array $data): array
    {
        $subject = 'Nueva Solicitud de Autorización';
        
        $tiposAutorizacion = [
            'salida' => 'Salida educativa',
            'viaje' => 'Viaje de estudios',
            'campamento' => 'Campamento',
            'competencia' => 'Competencia/Olimpíada',
            'otro' => 'Otro'
        ];
        
        $body = $this->buildEmailBody('Solicitud de Autorización', [
            'Datos del Estudiante' => [
                'Nombre' => $data['nombreEstudiante'] ?? '',
                'Apellido' => $data['apellidoEstudiante'] ?? '',
                'DNI' => $data['dniEstudiante'] ?? '',
                'Curso' => $data['curso'] ?? ''
            ],
            'Datos de la Actividad' => [
                'Tipo' => $tiposAutorizacion[$data['tipoAutorizacion'] ?? ''] ?? $data['tipoAutorizacion'] ?? '',
                'Fecha' => $data['fechaActividad'] ?? '',
                'Destino' => $data['destino'] ?? ''
            ],
            'Datos del Tutor' => [
                'Nombre completo' => $data['nombreTutor'] ?? '',
                'DNI' => $data['dniTutor'] ?? '',
                'Email' => $data['email'] ?? '',
                'Teléfono' => $data['telefono'] ?? ''
            ],
            'Observaciones' => $data['comentarios'] ?? 'Sin observaciones'
        ]);
        
        return $this->sendNotification($subject, $body, $data['email'] ?? null);
    }
    
    /**
     * Procesa formulario de cooperadora
     * 
     * @param array $data Datos validados del formulario
     * @return array ['success' => bool, 'message' => string]
     */
    public function processCooperadora(array $data): array
    {
        $subject = 'Nueva Solicitud de Colaboración - Cooperadora';
        
        $vinculos = [
            'padre' => 'Padre/Madre/Tutor de estudiante',
            'exalumno' => 'Ex-alumno',
            'docente' => 'Docente/Personal',
            'vecino' => 'Vecino/Comunidad',
            'otro' => 'Otro'
        ];
        
        $tiposColaboracion = [
            'cuota' => 'Pago de cuota mensual',
            'donacion' => 'Donación única',
            'voluntariado' => 'Voluntariado',
            'materiales' => 'Donación de materiales'
        ];
        
        $body = $this->buildEmailBody('Solicitud de Colaboración', [
            'Datos Personales' => [
                'Nombre' => $data['nombre'] ?? '',
                'DNI' => $data['dni'] ?? '',
                'Email' => $data['email'] ?? '',
                'Teléfono' => $data['telefono'] ?? ''
            ],
            'Información' => [
                'Vínculo con la escuela' => $vinculos[$data['vinculo'] ?? ''] ?? $data['vinculo'] ?? '',
                'Tipo de colaboración' => $tiposColaboracion[$data['tipoColaboracion'] ?? ''] ?? $data['tipoColaboracion'] ?? ''
            ],
            'Comentarios' => $data['comentarios'] ?? 'Sin comentarios'
        ]);
        
        return $this->sendNotification($subject, $body, $data['email'] ?? null);
    }
    
    /**
     * Procesa formulario de equivalencias
     * 
     * @param array $data Datos validados del formulario
     * @return array ['success' => bool, 'message' => string]
     */
    public function processEquivalencias(array $data): array
    {
        $subject = 'Nueva Inscripción para Equivalencias';
        
        $especialidades = [
            'mmo' => 'Maestro Mayor de Obras',
            'alimentos' => 'Técnico en Alimentos',
            'electromecanica' => 'Técnico en Electromecánica',
            'programacion' => 'Técnico en Programación',
            'informatica' => 'Técnico en Informática'
        ];
        
        $body = $this->buildEmailBody('Inscripción para Equivalencias', [
            'Datos del Estudiante' => [
                'Nombre' => $data['nombre'] ?? '',
                'Apellido' => $data['apellido'] ?? '',
                'DNI' => $data['dni'] ?? '',
                'Fecha de Nacimiento' => $data['fechaNacimiento'] ?? '',
                'Escuela de origen' => $data['escuelaOrigen'] ?? '',
                'Último curso aprobado' => $data['ultimoCurso'] ?? ''
            ],
            'Ingreso' => [
                'Especialidad' => $especialidades[$data['especialidad'] ?? ''] ?? $data['especialidad'] ?? '',
                'Curso de ingreso' => ($data['cursoIngreso'] ?? '') . '° año'
            ],
            'Datos del Tutor' => [
                'Nombre completo' => $data['nombreTutor'] ?? '',
                'Email' => $data['email'] ?? '',
                'Teléfono' => $data['telefono'] ?? ''
            ],
            'Comentarios' => $data['comentarios'] ?? 'Sin comentarios'
        ]);
        
        return $this->sendNotification($subject, $body, $data['email'] ?? null);
    }
    
    /**
     * Procesa formulario de exámenes regulares
     * 
     * @param array $data Datos validados del formulario
     * @return array ['success' => bool, 'message' => string]
     */
    public function processExamenes(array $data): array
    {
        $subject = 'Nueva Inscripción a Exámenes Regulares';
        
        $especialidades = [
            'mmo' => 'Maestro Mayor de Obras',
            'alimentos' => 'Técnico en Alimentos',
            'electromecanica' => 'Técnico en Electromecánica',
            'programacion' => 'Técnico en Programación',
            'informatica' => 'Técnico en Informática'
        ];
        
        $turnos = [
            'febrero' => 'Febrero',
            'julio' => 'Julio/Agosto',
            'diciembre' => 'Diciembre'
        ];
        
        $body = $this->buildEmailBody('Inscripción a Exámenes', [
            'Datos del Estudiante' => [
                'Nombre' => $data['nombre'] ?? '',
                'Apellido' => $data['apellido'] ?? '',
                'DNI' => $data['dni'] ?? '',
                'Curso' => ($data['curso'] ?? '') . '° año',
                'Especialidad' => $especialidades[$data['especialidad'] ?? ''] ?? $data['especialidad'] ?? ''
            ],
            'Examen' => [
                'Turno' => $turnos[$data['turno'] ?? ''] ?? $data['turno'] ?? '',
                'Materias a rendir' => $data['materias'] ?? ''
            ],
            'Contacto' => [
                'Email' => $data['email'] ?? '',
                'Teléfono' => $data['telefono'] ?? ''
            ]
        ]);
        
        return $this->sendNotification($subject, $body, $data['email'] ?? null);
    }
    
    /**
     * Construye el cuerpo del email
     * 
     * @param string $title Título del formulario
     * @param array $sections Secciones con datos
     * @return string HTML del email
     */
    private function buildEmailBody(string $title, array $sections): string
    {
        $html = "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: #1a365d; color: white; padding: 20px; text-align: center; }
                .header h1 { margin: 0; font-size: 24px; }
                .section { margin: 20px 0; padding: 15px; background: #f8f9fa; border-radius: 5px; }
                .section h2 { color: #1a365d; font-size: 18px; margin-top: 0; border-bottom: 2px solid #1a365d; padding-bottom: 10px; }
                .field { margin: 10px 0; }
                .field strong { color: #555; }
                .footer { text-align: center; margin-top: 30px; padding: 20px; color: #666; font-size: 12px; }
                .timestamp { color: #888; font-size: 11px; margin-top: 20px; }
            </style>
        </head>
        <body>
            <div class='container'>
                <div class='header'>
                    <h1>{$title}</h1>
                </div>";
        
        foreach ($sections as $sectionTitle => $fields) {
            if (is_array($fields)) {
                $html .= "<div class='section'><h2>{$sectionTitle}</h2>";
                foreach ($fields as $label => $value) {
                    $html .= "<div class='field'><strong>{$label}:</strong> " . htmlspecialchars($value) . "</div>";
                }
                $html .= "</div>";
            } else {
                // Es un campo simple (como comentarios)
                $html .= "<div class='section'><h2>{$sectionTitle}</h2>";
                $html .= "<p>" . nl2br(htmlspecialchars($fields)) . "</p>";
                $html .= "</div>";
            }
        }
        
        $timestamp = date('d/m/Y H:i:s');
        $html .= "
                <div class='timestamp'>
                    Formulario enviado el {$timestamp}
                </div>
                <div class='footer'>
                    <p>Este es un mensaje automático del sistema de formularios de EEST N°3 Eva Perón</p>
                </div>
            </div>
        </body>
        </html>";
        
        return $html;
    }
    
    /**
     * Envía la notificación por email
     * 
     * @param string $subject Asunto del email
     * @param string $body Cuerpo HTML
     * @param string|null $replyTo Email de respuesta
     * @return array ['success' => bool, 'message' => string]
     */
    private function sendNotification(string $subject, string $body, ?string $replyTo = null): array
    {
        try {
            $this->mailer->clearAddresses();
            $this->mailer->clearReplyTos();
            
            $this->mailer->addAddress($this->destinationEmail);
            
            if ($replyTo) {
                $this->mailer->addReplyTo($replyTo);
            }
            
            $this->mailer->isHTML(true);
            $this->mailer->Subject = $subject;
            $this->mailer->Body = $body;
            $this->mailer->AltBody = strip_tags(str_replace(['<br>', '<br/>', '<br />'], "\n", $body));
            
            $this->mailer->send();
            
            return [
                'success' => true,
                'message' => 'Tu solicitud ha sido enviada correctamente. Te contactaremos a la brevedad.'
            ];
        } catch (Exception $e) {
            error_log("Error enviando formulario: " . $e->getMessage());
            
            return [
                'success' => false,
                'message' => 'Hubo un error al enviar el formulario. Por favor, intentá nuevamente más tarde.'
            ];
        }
    }
}
