<?php

/**
 * Modelo TipoCuenta
 * 
 * Representa el tipo de cuenta de usuario en el sistema.
 * Tipos disponibles: Estandar (alumnos), Administrador, Mago (superadmin).
 * 
 * @package EEST3\Models
 * @author EEST N°3 Eva Perón
 */
class TipoCuenta
{
    /** @var int ID único del tipo de cuenta */
    private int $id;
    
    /** @var string Nombre del tipo (Estandar, Administrador, Mago) */
    private string $tipoCuenta;

    /**
     * Constructor de TipoCuenta
     * 
     * @param string $tipoCuenta Nombre del tipo
     * @param int $id ID de base de datos
     */
    public function __construct(string $tipoCuenta = "", int $id = 0)
    {
        $this->id = $id;
        $this->tipoCuenta = $tipoCuenta;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function getTipoCuenta(): string
    {
        return $this->tipoCuenta;
    }

    public function setTipoCuenta(string $tipoCuenta): void
    {
        $this->tipoCuenta = $tipoCuenta;
    }
}
