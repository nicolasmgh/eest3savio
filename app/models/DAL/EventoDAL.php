<?php

class EventoDAL extends DAL
{
    protected function doLoad(array $row): Evento
    {
        return new Evento(
            $row['id'],
            $row['titulo'],
            new DateTime($row['fecha']),
            $row['portada'],
            $row['contenido'],
            $row['idAutor'],
            $row['slug'] ?? ''
        );
    }

    public function insertEvento(Evento $evento): bool
    {
        require_once __DIR__ . '/../../modules/slug.php';
        $slug = generarSlug($evento->getTitulo());
        
        return $this->execute(
            "INSERT INTO eventos (titulo, fecha, portada, contenido, idAutor, slug) 
             VALUES (:titulo, :fecha, :portada, :contenido, :idAutor, :slug)",
            [
                'titulo' => $evento->getTitulo(),
                'fecha' => $evento->getFecha()->format('Y-m-d'),
                'portada' => $evento->getPortada(),
                'contenido' => $evento->getContenido(),
                'idAutor' => $evento->getIdAutor(),
                'slug' => $slug
            ]
        );
    }

    public function getEventosArray(int $limite = 20, int $idAutor = 0): array
    {
        $pdo = $this->conectar();

        if ($idAutor !== 0) {
            $stmt = $pdo->prepare("SELECT * FROM eventos WHERE idAutor = :idAutor ORDER BY id DESC LIMIT :limite");
            $stmt->bindValue(':idAutor', $idAutor, PDO::PARAM_INT);
            $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
        } else {
            $stmt = $pdo->prepare("SELECT * FROM eventos ORDER BY id DESC LIMIT :limite");
            $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
        }

        $stmt->execute();

        $eventos = [];
        while ($fila = $stmt->fetch()) {
            $eventos[] = $this->doLoad($fila);
        }

        return $eventos;
    }

    public function getEvento(int $id): ?Evento
    {
        return $this->getOne(
            "SELECT * FROM eventos WHERE id = :id",
            ['id' => $id]
        );
    }

    public function eliminarEvento(int $id): bool
    {
        return $this->execute(
            "DELETE FROM eventos WHERE id = :id",
            ['id' => $id]
        );
    }

    public function updateEvento(Evento $evento): bool
    {
        $params = [
            'titulo' => $evento->getTitulo(),
            'fecha' => $evento->getFecha()->format('Y-m-d'),
            'contenido' => $evento->getContenido(),
            'id' => $evento->getId()
        ];

        if ($evento->getPortada() !== '') {
            return $this->execute(
                "UPDATE eventos SET titulo = :titulo, fecha = :fecha, 
                 contenido = :contenido, portada = :portada WHERE id = :id",
                array_merge($params, ['portada' => $evento->getPortada()])
            );
        }

        return $this->execute(
            "UPDATE eventos SET titulo = :titulo, fecha = :fecha, 
             contenido = :contenido WHERE id = :id",
            $params
        );
    }
}
