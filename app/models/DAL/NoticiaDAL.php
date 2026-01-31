<?php

class NoticiaDAL extends DAL
{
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

    public function getNoticia(int $id): ?Noticia
    {
        return $this->getOne(
            "SELECT * FROM noticias WHERE id = :id",
            ['id' => $id]
        );
    }

    public function eliminarNoticia(int $id): bool
    {
        return $this->execute(
            "DELETE FROM noticias WHERE id = :id",
            ['id' => $id]
        );
    }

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
