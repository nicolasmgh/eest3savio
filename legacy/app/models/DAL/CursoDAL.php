<?php

/**
 * Data Access Layer para Curso
 * 
 * Gestiona las operaciones CRUD para cursos escolares
 * y proporciona métodos para obtener años y divisiones disponibles.
 * 
 * @package EEST3\Models\DAL
 * @extends DAL
 * @author EEST N°3 Eva Perón
 */
class CursoDAL extends DAL
{
    /**
     * Transforma una fila de BD en objeto Curso
     * 
     * @param array $row Fila de la tabla cursos
     * @return Curso Instancia del curso
     */
    protected function doLoad(array $row): Curso
    {
        return new Curso($row['anio'], $row['division'], $row['id']);
    }

    /**
     * Inserta un nuevo curso
     * 
     * @param Curso $curso Curso a insertar
     * @return bool True si se insertó correctamente
     */
    public function insertCurso(Curso $curso): bool
    {
        return $this->execute(
            "INSERT INTO cursos (anio, division) VALUES (:anio, :division)",
            [
                'anio' => $curso->getAnio(),
                'division' => $curso->getDivision()
            ]
        );
    }

    /**
     * Obtiene todos los cursos
     * 
     * @return array<Curso> Array de objetos Curso
     */
    public function getCursosArray(): array
    {
        return $this->getAll("SELECT * FROM cursos", []);
    }

    /**
     * Busca un curso por su ID
     * 
     * @param int $id ID del curso
     * @return Curso|null Curso encontrado o Curso vacío si no existe
     */
    public function getCurso(int $id): ?Curso
    {
        return $this->getOne(
            "SELECT * FROM cursos WHERE id = :id",
            ['id' => $id]
        ) ?? new Curso();
    }

    /**
     * Elimina un curso
     * 
     * @param int $id ID del curso a eliminar
     * @return bool True si se eliminó correctamente
     */
    public function eliminarCurso(int $id): bool
    {
        return $this->execute(
            "DELETE FROM cursos WHERE id = :id",
            ['id' => $id]
        );
    }

    /**
     * Obtiene los años escolares disponibles (sin duplicados)
     * 
     * @return array<int> Array de años ordenados
     */
    public function getAniosArray(): array
    {
        $pdo = $this->conectar();
        $stmt = $pdo->query("SELECT DISTINCT anio FROM cursos ORDER BY anio");
        
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    /**
     * Obtiene las divisiones disponibles (sin duplicados)
     * 
     * @return array<int> Array de divisiones ordenadas
     */
    public function getDivisionesArray(): array
    {
        $pdo = $this->conectar();
        $stmt = $pdo->query("SELECT DISTINCT division FROM cursos ORDER BY division");
        
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
}
