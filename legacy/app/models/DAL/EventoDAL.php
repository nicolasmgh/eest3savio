<?php

/**
 * Data Access Layer para Evento
 * 
 * Gestiona las operaciones de base de datos para eventos
 * institucionales: crear, leer, actualizar y eliminar.
 * 
 * @package EEST3\Models\DAL
 * @extends DAL
 * @author EEST N°3 Eva Perón
 */
class EventoDAL extends DAL
{
    /**
     * Transforma una fila de BD en objeto Evento
     * 
     * @param array $row Fila de la tabla eventos
     * @return Evento Instancia del evento
     */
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

    /**
     * Inserta un nuevo evento en la base de datos
     * 
     * El slug se genera automáticamente a partir del título.
     * 
     * @param Evento $evento Evento a insertar
     * @return bool True si se insertó correctamente
     */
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

    /**
     * Obtiene eventos ordenados por fecha de creación (más recientes primero)
     * 
     * @param int $limite Cantidad máxima de eventos a retornar
     * @param int $idAutor Filtrar por autor (0 = todos los autores)
     * @return array<Evento> Array de objetos Evento
     */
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

    /**
     * Busca un evento por su ID
     * 
     * @param int $id ID del evento
     * @return Evento|null Evento encontrado o null
     */
    public function getEvento(int $id): ?Evento
    {
        return $this->getOne(
            "SELECT * FROM eventos WHERE id = :id",
            ['id' => $id]
        );
    }

    /**
     * Elimina un evento de la base de datos
     * 
     * @param int $id ID del evento a eliminar
     * @return bool True si se eliminó correctamente
     * 
     * @warning No elimina la imagen de portada del servidor
     */
    public function eliminarEvento(int $id): bool
    {
        return $this->execute(
            "DELETE FROM eventos WHERE id = :id",
            ['id' => $id]
        );
    }

    /**
     * Actualiza los datos de un evento existente
     * 
     * Si la portada está vacía, mantiene la imagen actual.
     * 
     * @param Evento $evento Evento con los datos actualizados
     * @return bool True si se actualizó correctamente
     */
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
