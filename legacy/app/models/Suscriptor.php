<?php

/**
 * Modelo de Suscriptor del Newsletter
 * 
 * Representa a un usuario suscrito al boletín de noticias.
 * Incluye manejo de estado activo/inactivo y token para darse de baja.
 * 
 * @package App\Models
 */
class Suscriptor
{
    private int $id;
    private string $email;
    private DateTime $fechaSuscripcion;
    private bool $activo;
    private ?string $tokenBaja;

    /**
     * Constructor del Suscriptor
     * 
     * @param string $email Email del suscriptor
     * @param int $id ID en la base de datos (0 para nuevos)
     * @param DateTime $fechaSuscripcion Fecha de suscripción
     * @param bool $activo Estado de la suscripción
     * @param string|null $tokenBaja Token único para darse de baja
     */
    public function __construct(
        string $email,
        int $id = 0,
        DateTime $fechaSuscripcion = new DateTime(),
        bool $activo = true,
        ?string $tokenBaja = null
    ) {
        $this->email = $email;
        $this->id = $id;
        $this->fechaSuscripcion = $fechaSuscripcion;
        $this->activo = $activo;
        $this->tokenBaja = $tokenBaja;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): void
    {
        $this->email = $email;
    }

    public function getFechaSuscripcion(): DateTime
    {
        return $this->fechaSuscripcion;
    }

    public function setFechaSuscripcion(DateTime $fechaSuscripcion): void
    {
        $this->fechaSuscripcion = $fechaSuscripcion;
    }

    public function isActivo(): bool
    {
        return $this->activo;
    }

    public function setActivo(bool $activo): void
    {
        $this->activo = $activo;
    }

    public function getTokenBaja(): ?string
    {
        return $this->tokenBaja;
    }

    public function setTokenBaja(?string $tokenBaja): void
    {
        $this->tokenBaja = $tokenBaja;
    }

    /**
     * Genera un token único para darse de baja
     */
    public function generarTokenBaja(): string
    {
        $this->tokenBaja = bin2hex(random_bytes(32));
        return $this->tokenBaja;
    }
}
