<?php

/**
 * Data Access Layer para Noticia
 * 
 * Gestiona las operaciones de base de datos para noticias:
 * crear, leer, actualizar y eliminar noticias institucionales.
 * 
 * @package EEST3\Models\DAL
 * @extends DAL
 * @author EEST N°3 Eva Perón
 */
class NoticiaDAL extends DAL
{
    /**
     * Transforma una fila de BD en objeto Noticia
     * 
     * Carga automáticamente la categoría asociada.
     * 
     * @param array $row Fila de la tabla noticias
     * @return Noticia Instancia de la noticia
     */
    protected function doLoad(array $row): Noticia
    {
        $categoriaDAL = new CategoriaDAL();
        $categoria = $categoriaDAL->getCategoria((int) $row['idCategoria']);

        return new Noticia(
            $row['id'],
            $row['titulo'],
            $row['slug'] ?? '',
            $categoria,
            $row['portada'],
            $row['contenido'],
            new DateTime($row['fecha']),
            new DateTime($row['hora']),
            $row['idAutor']
        );
    }

    /**
     * Inserta una nueva noticia en la base de datos
     * 
     * El slug se genera automáticamente a partir del título
     * si no se proporciona uno.
     * 
     * @param Noticia $noticia Noticia a insertar
     * @return bool True si se insertó correctamente
     */
    public function insertNoticia(Noticia $noticia): bool
    {
        // Generar slug automáticamente si no tiene
        $slug = $noticia->getSlug() ?: generarSlug($noticia->getTitulo());

        return $this->execute(
            "INSERT INTO noticias (titulo, slug, idCategoria, portada, contenido, fecha, hora, idAutor) 
             VALUES (:titulo, :slug, :idCategoria, :portada, :contenido, :fecha, :hora, :idAutor)",
            [
                'titulo' => $noticia->getTitulo(),
                'slug' => $slug,
                'idCategoria' => $noticia->getCategoria()->getId(),
                'portada' => $noticia->getPortada(),
                'contenido' => $noticia->getContenido(),
                'fecha' => $noticia->getFecha()->format('Y-m-d'),
                'hora' => $noticia->getHora()->format('H:i:s'),
                'idAutor' => $noticia->getIdAutor()
            ]
        );
    }

    /**
     * Obtiene noticias ordenadas por fecha (más recientes primero)
     * 
     * @param int $limite Cantidad máxima de noticias a retornar
     * @param int $idAutor Filtrar por autor (0 = todos los autores)
     * @return array<Noticia> Array de objetos Noticia
     */
    public function getNoticiasArray(int $limite = 20, int $idAutor = 0): array
    {
        if ($idAutor !== 0) {
            $pdo = $this->conectar();
            $stmt = $pdo->prepare("SELECT * FROM noticias WHERE idAutor = :idAutor ORDER BY id DESC LIMIT :limite");
            $stmt->bindValue(':idAutor', $idAutor, PDO::PARAM_INT);
            $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
            $stmt->execute();
        } else {
            $pdo = $this->conectar();
            $stmt = $pdo->prepare("SELECT * FROM noticias ORDER BY id DESC LIMIT :limite");
            $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
            $stmt->execute();
        }

        $noticias = [];
        while ($fila = $stmt->fetch()) {
            $noticias[] = $this->doLoad($fila);
        }

        return $noticias;
    }

    /**
     * Busca una noticia por su ID
     * 
     * @param int $id ID de la noticia
     * @return Noticia|null Noticia encontrada o null
     */
    public function getNoticia(int $id): ?Noticia
    {
        return $this->getOne(
            "SELECT * FROM noticias WHERE id = :id",
            ['id' => $id]
        );
    }

    /**
     * Elimina una noticia de la base de datos
     * 
     * @param int $id ID de la noticia a eliminar
     * @return bool True si se eliminó correctamente
     * 
     * @warning No elimina la imagen de portada del servidor
     */
    public function eliminarNoticia(int $id): bool
    {
        return $this->execute(
            "DELETE FROM noticias WHERE id = :id",
            ['id' => $id]
        );
    }

    /**
     * Actualiza los datos de una noticia existente
     * 
     * Si la portada está vacía, mantiene la imagen actual.
     * 
     * @param Noticia $noticia Noticia con los datos actualizados
     * @return bool True si se actualizó correctamente
     */
    public function updateNoticia(Noticia $noticia): bool
    {
        $params = [
            'titulo' => $noticia->getTitulo(),
            'idCategoria' => $noticia->getCategoria()->getId(),
            'fecha' => $noticia->getFecha()->format('Y-m-d'),
            'hora' => $noticia->getHora()->format('H:i:s'),
            'contenido' => $noticia->getContenido(),
            'id' => $noticia->getId()
        ];

        if ($noticia->getPortada() !== '') {
            return $this->execute(
                "UPDATE noticias SET titulo = :titulo, idCategoria = :idCategoria, 
                 fecha = :fecha, hora = :hora, contenido = :contenido, portada = :portada 
                 WHERE id = :id",
                array_merge($params, ['portada' => $noticia->getPortada()])
            );
        }

        return $this->execute(
            "UPDATE noticias SET titulo = :titulo, idCategoria = :idCategoria, 
             fecha = :fecha, hora = :hora, contenido = :contenido 
             WHERE id = :id",
            $params
        );
    }
}
