<?php

/**
 * Modelo Usuario
 * 
 * Representa un usuario del sistema, ya sea alumno o administrador.
 * Los usuarios estándar (alumnos) tienen legajo y curso asociado.
 * 
 * @package EEST3\Models
 * @author EEST N°3 Eva Perón
 */
class Usuario
{
    /** @var int ID único del usuario en la base de datos */
    private int $id;
    
    /** @var string Nombre del usuario */
    private string $nombre;
    
    /** @var string Apellido del usuario */
    private string $apellido;
    
    /** @var string Correo electrónico (único, usado para login) */
    private string $correo;
    
    /** @var string Contraseña (solo en memoria, hasheada en BD) */
    private string $password;
    
    /** @var string Legajo del alumno (vacío para administradores) */
    private string $legajo;
    
    /** @var Curso Curso al que pertenece (solo alumnos) */
    private Curso $curso;
    
    /** @var TipoCuenta Tipo de cuenta (Estandar, Administrador, Mago) */
    private TipoCuenta $tipoCuenta;
    
    /** @var DateTime Fecha de alta en el sistema */
    private DateTime $fechaAlta;

    /**
     * Constructor del Usuario
     * 
     * @param string $nombre Nombre del usuario
     * @param string $apellido Apellido del usuario
     * @param string $correo Correo electrónico
     * @param TipoCuenta $tipoCuenta Tipo de cuenta
     * @param string $legajo Legajo (solo alumnos)
     * @param Curso $curso Curso asignado (solo alumnos)
     * @param int $id ID (0 para nuevos usuarios)
     * @param DateTime $fechaAlta Fecha de registro
     * @param string $password Contraseña en texto plano
     */
    public function __construct(
        string $nombre,
        string $apellido,
        string $correo,
        TipoCuenta $tipoCuenta = new TipoCuenta(),
        string $legajo = "",
        Curso $curso = new Curso(),
        int $id = 0,
        DateTime $fechaAlta = new Datetime(),
        string $password = ""
    ) {
        $this->nombre = $nombre;
        $this->apellido = $apellido;
        $this->correo = $correo;
        $this->tipoCuenta = $tipoCuenta;
        $this->legajo = $legajo;
        $this->curso = $curso;
        $this->id = $id;
        $this->fechaAlta = $fechaAlta;
        $this->password = $password;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }

    public function setNombre(string $nombre): void
    {
        $this->nombre = $nombre;
    }

    public function getApellido(): string
    {
        return $this->apellido;
    }

    public function setApellido(string $apellido): void
    {
        $this->apellido = $apellido;
    }

    public function getCorreo(): string
    {
        return $this->correo;
    }

    public function setCorreo(string $correo): void
    {
        $this->correo = $correo;
    }

    public function getPassword(): string
    {
        return $this->password;
    }

    public function setPassword(string $password): void
    {
        $this->password = $password;
    }

    public function getLegajo(): string
    {
        return $this->legajo;
    }

    public function setLegajo(string $legajo): void
    {
        $this->legajo = $legajo;
    }

    public function getCurso(): Curso
    {
        return $this->curso;
    }

    public function setCurso(Curso $curso): void
    {
        $this->curso = $curso;
    }

    public function getTipoCuenta(): TipoCuenta
    {
        return $this->tipoCuenta;
    }

    public function setTipoCuenta(TipoCuenta $tipoCuenta): void
    {
        $this->tipoCuenta = $tipoCuenta;
    }

    public function getFechaAlta(): DateTime
    {
        return $this->fechaAlta;
    }

    public function setFechaAlta(DateTime $fechaAlta): void
    {
        $this->fechaAlta = $fechaAlta;
    }
}
