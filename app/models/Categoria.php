<?php

class Categoria
{
    private int $id;
    private string $categoria;

    public function __construct(int $id = 0, string $categoria = "")
    {
        $this->id = $id;
        $this->categoria = $categoria;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function getCategoria(): string
    {
        return $this->categoria;
    }

    public function setCategoria(string $categoria): void
    {
        $this->categoria = $categoria;
    }
}
