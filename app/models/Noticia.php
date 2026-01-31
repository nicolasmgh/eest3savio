<?php

/**
 * Modelo Noticia
 * 
 * Representa una noticia institucional del sitio.
 * Las noticias tienen categoría, portada (imagen), contenido HTML
 * y un slug para URLs amigables.
 * 
 * @package EEST3\Models
 * @author EEST N°3 Eva Perón
 */
class Noticia
{
    /** @var int ID único de la noticia */
    private int $id;
    
    /** @var string Título de la noticia */
    private string $titulo;
    
    /** @var string Slug URL-friendly (ej: "nueva-biblioteca-escolar") */
    private string $slug;
    
    /** @var Categoria Categoría a la que pertenece */
    private Categoria $categoria;
    
    /** @var string Nombre del archivo de imagen de portada */
    private string $portada;
    
    /** @var string Contenido HTML de la noticia */
    private string $contenido;
    
    /** @var DateTime Fecha de publicación */
    private DateTime $fecha;
    
    /** @var DateTime Hora de publicación */
    private DateTime $hora;
    
    /** @var int ID del usuario autor */
    private int $idAutor;

    /**
     * Constructor de Noticia
     * 
     * @param int $id ID (0 para nuevas noticias)
     * @param string $titulo Título de la noticia
     * @param string $slug Slug para URL (se genera automáticamente si está vacío)
     * @param Categoria $categoria Categoría asignada
     * @param string $portada Nombre del archivo de imagen
     * @param string $contenido Contenido HTML
     * @param DateTime $fecha Fecha de publicación
     * @param DateTime $hora Hora de publicación
     * @param int $idAutor ID del autor
     */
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

    /**
     * Obtiene la URL de la imagen de portada
     * Devuelve imagen por defecto si no existe el archivo
     */
    public function getPortadaUrl(): string
    {
        $basePath = "/assets/images/noticias/";
        $filePath = PUBLIC_PATH . "/assets/images/noticias/" . $this->portada;
        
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
