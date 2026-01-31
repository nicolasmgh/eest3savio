<?php

class Evento
{
    private int $id;
    private string $titulo;
    private DateTime $fecha;
    private string $portada;
    private string $contenido;
    private int $idAutor;
    private string $slug;

    public function __construct(int $id = 0, string $titulo = "", DateTime $fecha = new DateTime(), string $portada = "", string $contenido = "", int $idAutor = 0, string $slug = "")
    {
        $this->id = $id;
        $this->titulo = $titulo;
        $this->fecha = $fecha;
        $this->portada = $portada;
        $this->contenido = $contenido;
        $this->idAutor = $idAutor;
        $this->slug = $slug;
    }
    
    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function getTitulo(): string
    {
        return $this->titulo;
    }

    public function setTitulo(string $titulo): void
    {
        $this->titulo = $titulo;
    }

    public function getFecha(): DateTime
    {
        return $this->fecha;
    }

    public function setFecha(DateTime $fecha): void
    {
        $this->fecha = $fecha;
    }

    public function getPortada(): string
    {
        return $this->portada;
    }

    public function setPortada(string $portada): void
    {
        $this->portada = $portada;
    }

    public function getContenido(): string
    {
        return $this->contenido;
    }

    public function setContenido(string $contenido): void
    {
        $this->contenido = $contenido;
    }

    public function getIdAutor(): int
    {
        return $this->idAutor;
    }

    public function setIdAutor(int $idAutor): void
    {
        $this->idAutor = $idAutor;
    }

    public function getSlug(): string
    {
        return $this->slug;
    }

    public function setSlug(string $slug): void
    {
        $this->slug = $slug;
    }

    public function getUrl(): string
    {
        return "/eventos/{$this->id}/{$this->slug}";
    }
}
