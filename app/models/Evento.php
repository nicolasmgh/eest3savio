<?php

/**
 * Modelo Evento
 * 
 * Representa un evento institucional (actos, ferias, reuniones, etc.)
 * Los eventos tienen fecha programada, portada y contenido HTML.
 * 
 * @package EEST3\Models
 * @author EEST N°3 Eva Perón
 */
class Evento
{
    /** @var int ID único del evento */
    private int $id;
    
    /** @var string Título del evento */
    private string $titulo;
    
    /** @var DateTime Fecha programada del evento */
    private DateTime $fecha;
    
    /** @var string Nombre del archivo de imagen de portada */
    private string $portada;
    
    /** @var string Contenido HTML con descripción del evento */
    private string $contenido;
    
    /** @var int ID del usuario que creó el evento */
    private int $idAutor;
    
    /** @var string Slug URL-friendly */
    private string $slug;

    /**
     * Constructor de Evento
     * 
     * @param int $id ID (0 para nuevos eventos)
     * @param string $titulo Título del evento
     * @param DateTime $fecha Fecha programada
     * @param string $portada Nombre del archivo de imagen
     * @param string $contenido Descripción HTML
     * @param int $idAutor ID del creador
     * @param string $slug Slug para URL amigable
     */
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

    /**
     * Obtiene la URL de la imagen de portada
     * Devuelve imagen por defecto si no existe el archivo
     */
    public function getPortadaUrl(): string
    {
        $basePath = "/assets/images/eventos/";
        $filePath = PUBLIC_PATH . "/assets/images/eventos/" . $this->portada;
        
        if (!empty($this->portada) && file_exists($filePath)) {
            return $basePath . $this->portada;
        }
        
        return $basePath . "default.webp";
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

    /**
     * Genera la URL completa del evento
     * 
     * @return string URL en formato /eventos/{id}/{slug}
     */
    public function getUrl(): string
    {
        return "/eventos/{$this->id}/{$this->slug}";
    }
}
