<?php

/**
 * Modelo Categoria
 * 
 * Representa una categoría para clasificar noticias
 * (ej: "Institucional", "Deportes", "Cultura", etc.)
 * 
 * @package EEST3\Models
 * @author EEST N°3 Eva Perón
 */
class Categoria
{
    /** @var int ID único de la categoría */
    private int $id;
    
    /** @var string Nombre de la categoría */
    private string $categoria;

    /**
     * Constructor de Categoria
     * 
     * @param int $id ID (0 para nuevas categorías)
     * @param string $categoria Nombre de la categoría
     */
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
