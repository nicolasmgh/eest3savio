<?php
/**
 * Servicio de Validación de Formularios
 * 
 * Proporciona validación server-side para todos los formularios públicos.
 * 
 * @package EEST3Savio
 * @subpackage Modules
 */
class FormValidator
{
    /** @var array Errores de validación */
    private array $errors = [];
    
    /** @var array Datos validados y sanitizados */
    private array $validated = [];
    
    /** @var array Datos crudos del formulario */
    private array $data = [];
    
    /**
     * Constructor
     * 
     * @param array $data Datos a validar (típicamente $_POST)
     */
    public function __construct(array $data)
    {
        $this->data = $data;
    }
    
    /**
     * Valida un campo de texto
     * 
     * @param string $field Nombre del campo
     * @param string $label Etiqueta para mensajes de error
     * @param bool $required Si es obligatorio
     * @param int $minLength Longitud mínima
     * @param int $maxLength Longitud máxima
     * @return self
     */
    public function text(
        string $field, 
        string $label, 
        bool $required = true,
        int $minLength = 2,
        int $maxLength = 255
    ): self {
        $value = trim($this->data[$field] ?? '');
        
        if ($required && empty($value)) {
            $this->errors[$field] = "{$label} es obligatorio.";
            return $this;
        }
        
        if (!empty($value)) {
            if (strlen($value) < $minLength) {
                $this->errors[$field] = "{$label} debe tener al menos {$minLength} caracteres.";
                return $this;
            }
            
            if (strlen($value) > $maxLength) {
                $this->errors[$field] = "{$label} no puede superar los {$maxLength} caracteres.";
                return $this;
            }
        }
        
        $this->validated[$field] = htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
        return $this;
    }
    
    /**
     * Valida un email
     * 
     * @param string $field Nombre del campo
     * @param string $label Etiqueta para mensajes
     * @param bool $required Si es obligatorio
     * @return self
     */
    public function email(
        string $field, 
        string $label = 'Email',
        bool $required = true
    ): self {
        $value = trim($this->data[$field] ?? '');
        
        if ($required && empty($value)) {
            $this->errors[$field] = "{$label} es obligatorio.";
            return $this;
        }
        
        if (!empty($value) && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
            $this->errors[$field] = "{$label} no tiene un formato válido.";
            return $this;
        }
        
        $this->validated[$field] = strtolower($value);
        return $this;
    }
    
    /**
     * Valida un DNI argentino
     * 
     * @param string $field Nombre del campo
     * @param string $label Etiqueta para mensajes
     * @param bool $required Si es obligatorio
     * @return self
     */
    public function dni(
        string $field, 
        string $label = 'DNI',
        bool $required = true
    ): self {
        $value = preg_replace('/[^0-9]/', '', $this->data[$field] ?? '');
        
        if ($required && empty($value)) {
            $this->errors[$field] = "{$label} es obligatorio.";
            return $this;
        }
        
        if (!empty($value)) {
            if (strlen($value) < 7 || strlen($value) > 8) {
                $this->errors[$field] = "{$label} debe tener entre 7 y 8 dígitos.";
                return $this;
            }
        }
        
        $this->validated[$field] = $value;
        return $this;
    }
    
    /**
     * Valida un teléfono
     * 
     * @param string $field Nombre del campo
     * @param string $label Etiqueta para mensajes
     * @param bool $required Si es obligatorio
     * @return self
     */
    public function phone(
        string $field, 
        string $label = 'Teléfono',
        bool $required = true
    ): self {
        $value = preg_replace('/[^0-9+\-\s]/', '', $this->data[$field] ?? '');
        $digits = preg_replace('/[^0-9]/', '', $value);
        
        if ($required && empty($digits)) {
            $this->errors[$field] = "{$label} es obligatorio.";
            return $this;
        }
        
        if (!empty($digits) && strlen($digits) < 10) {
            $this->errors[$field] = "{$label} debe tener al menos 10 dígitos.";
            return $this;
        }
        
        $this->validated[$field] = $value;
        return $this;
    }
    
    /**
     * Valida una fecha
     * 
     * @param string $field Nombre del campo
     * @param string $label Etiqueta para mensajes
     * @param bool $required Si es obligatorio
     * @param bool $allowFuture Si permite fechas futuras
     * @param bool $allowPast Si permite fechas pasadas
     * @return self
     */
    public function date(
        string $field, 
        string $label = 'Fecha',
        bool $required = true,
        bool $allowFuture = true,
        bool $allowPast = true
    ): self {
        $value = trim($this->data[$field] ?? '');
        
        if ($required && empty($value)) {
            $this->errors[$field] = "{$label} es obligatorio.";
            return $this;
        }
        
        if (!empty($value)) {
            $date = DateTime::createFromFormat('Y-m-d', $value);
            
            if (!$date || $date->format('Y-m-d') !== $value) {
                $this->errors[$field] = "{$label} no tiene un formato válido.";
                return $this;
            }
            
            $today = new DateTime('today');
            
            if (!$allowFuture && $date > $today) {
                $this->errors[$field] = "{$label} no puede ser una fecha futura.";
                return $this;
            }
            
            if (!$allowPast && $date < $today) {
                $this->errors[$field] = "{$label} no puede ser una fecha pasada.";
                return $this;
            }
        }
        
        $this->validated[$field] = $value;
        return $this;
    }
    
    /**
     * Valida un campo select
     * 
     * @param string $field Nombre del campo
     * @param string $label Etiqueta para mensajes
     * @param array $allowedValues Valores permitidos
     * @param bool $required Si es obligatorio
     * @return self
     */
    public function select(
        string $field, 
        string $label,
        array $allowedValues,
        bool $required = true
    ): self {
        $value = trim($this->data[$field] ?? '');
        
        if ($required && empty($value)) {
            $this->errors[$field] = "Debe seleccionar {$label}.";
            return $this;
        }
        
        if (!empty($value) && !in_array($value, $allowedValues)) {
            $this->errors[$field] = "El valor seleccionado para {$label} no es válido.";
            return $this;
        }
        
        $this->validated[$field] = $value;
        return $this;
    }
    
    /**
     * Valida un campo radio
     * 
     * @param string $field Nombre del campo
     * @param string $label Etiqueta para mensajes
     * @param array $allowedValues Valores permitidos
     * @param bool $required Si es obligatorio
     * @return self
     */
    public function radio(
        string $field, 
        string $label,
        array $allowedValues,
        bool $required = true
    ): self {
        return $this->select($field, $label, $allowedValues, $required);
    }
    
    /**
     * Valida un checkbox
     * 
     * @param string $field Nombre del campo
     * @param string $label Etiqueta para mensajes
     * @param bool $required Si debe estar marcado
     * @return self
     */
    public function checkbox(
        string $field, 
        string $label,
        bool $required = true
    ): self {
        $value = isset($this->data[$field]);
        
        if ($required && !$value) {
            $this->errors[$field] = "Debe aceptar {$label}.";
            return $this;
        }
        
        $this->validated[$field] = $value;
        return $this;
    }
    
    /**
     * Valida un textarea
     * 
     * @param string $field Nombre del campo
     * @param string $label Etiqueta para mensajes
     * @param bool $required Si es obligatorio
     * @param int $maxLength Longitud máxima
     * @return self
     */
    public function textarea(
        string $field, 
        string $label,
        bool $required = false,
        int $maxLength = 2000
    ): self {
        return $this->text($field, $label, $required, 0, $maxLength);
    }
    
    /**
     * Verifica si la validación pasó
     * 
     * @return bool
     */
    public function passes(): bool
    {
        return empty($this->errors);
    }
    
    /**
     * Verifica si la validación falló
     * 
     * @return bool
     */
    public function fails(): bool
    {
        return !empty($this->errors);
    }
    
    /**
     * Obtiene todos los errores
     * 
     * @return array
     */
    public function getErrors(): array
    {
        return $this->errors;
    }
    
    /**
     * Obtiene el primer error
     * 
     * @return string|null
     */
    public function getFirstError(): ?string
    {
        return !empty($this->errors) ? reset($this->errors) : null;
    }
    
    /**
     * Obtiene los datos validados
     * 
     * @return array
     */
    public function getValidated(): array
    {
        return $this->validated;
    }
    
    /**
     * Obtiene un valor validado específico
     * 
     * @param string $field Nombre del campo
     * @param mixed $default Valor por defecto
     * @return mixed
     */
    public function get(string $field, $default = null)
    {
        return $this->validated[$field] ?? $default;
    }
}
