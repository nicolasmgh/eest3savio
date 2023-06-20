<?php

class TipoCuenta
{
    private int $id;
    private string $tipoCuenta;

    public function __construct(int $id, string $tipoCuenta)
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
