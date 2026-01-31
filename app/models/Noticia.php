<?php

class Noticia
{
    private int $id;
    private string $titulo;
    private string $slug;
    private Categoria $categoria;
    private string $portada;
    private string $contenido;
    private DateTime $fecha;
    private DateTime $hora;
    private int $idAutor;

    public function __construct(int $id = 0, string $titulo = "", string $slug = "", Categoria $categoria = new Categoria(), string $portada = "", string $contenido = "", DateTime $fecha = new DateTime(), DateTime $hora = new DateTime(), int $idAutor = 0)
    {
        $this->id = $id;
        $this->titulo = $titulo;
        $this->slug = $slug;
        $this->categoria = $categoria;
        $this->portada = $portada;
        $this->contenido = $contenido;
        $this->fecha = $fecha;
        $this->hora = $hora;
        $this->idAutor = $idAutor;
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

    public function getSlug(): string
    {
        return $this->slug;
    }

    public function setSlug(string $slug): void
    {
        $this->slug = $slug;
    }

    /**
     * Genera la URL amigable de la noticia
     * Ejemplo: /noticias/9/le-cayo-un-balde
     */
    public function getUrl(): string
    {
        return "/noticias/{$this->id}/{$this->slug}";
    }

    public function getCategoria(): Categoria
    {
        return $this->categoria;
    }

    public function setCategoria(Categoria $categoria): void
    {
        $this->categoria = $categoria;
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

    public function getFecha(): DateTime
    {
        return $this->fecha;
    }

    public function setFecha(DateTime $fecha): void
    {
        $this->fecha = $fecha;
    }

    public function getHora(): DateTime
    {
        return $this->hora;
    }

    public function setHora(DateTime $hora): void
    {
        $this->hora = $hora;
    }

    public function getIdAutor(): int
    {
        return $this->idAutor;
    }

    public function setIdAutor(int $idAutor): void
    {
        $this->idAutor = $idAutor;
    }
}
