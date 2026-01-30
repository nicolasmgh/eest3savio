<?php

class Curso
{
    private int $anio;
    private int $division;
    private int $id;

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
