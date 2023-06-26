<?php

require_once('Curso.php');
require_once('TipoCuenta.php');

class Usuario
{
    private int $id;
    private string $nombre;
    private string $apellido;
    private string $correo;
    private string $password;
    private string $legajo;
    private Curso $curso;
    private TipoCuenta $tipoCuenta;
    private DateTime $fechaAlta;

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
