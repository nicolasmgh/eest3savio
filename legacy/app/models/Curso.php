<?php

/**
 * Modelo Curso
 * 
 * Representa un curso escolar definido por año y división
 * (ej: 3°2° = año 3, división 2).
 * 
 * @package EEST3\Models
 * @author EEST N°3 Eva Perón
 */
class Curso
{
    /** @var int Año del curso (1-7) */
    private int $anio;
    
    /** @var int División del curso */
    private int $division;
    
    /** @var int ID único en la base de datos */
    private int $id;

    /**
     * Constructor de Curso
     * 
     * @param int $anio Año escolar (0 = no aplica)
     * @param int $division División (0 = no aplica)
     * @param int $id ID de base de datos
     */
    public function __construct(int $anio = 0, int $division = 0, int $id = 0)
    {
        $this->anio = $anio;
        $this->division = $division;
        $this->id = $id;
    }

    public function getAnio(): int
    {
        return $this->anio;
    }

    public function setAnio(int $anio): void
    {
        $this->anio = $anio;
    }

    public function getDivision(): int
    {
        return $this->division;
    }

    public function setDivision(int $division): void
    {
        $this->division = $division;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }
}
