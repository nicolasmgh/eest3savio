<?php

class CursoDAL extends DAL
{
    protected function doLoad(array $row): Curso
    {
        return new Curso($row['anio'], $row['division'], $row['id']);
    }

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

    public function getCursosArray(): array
    {
        return $this->getAll("SELECT * FROM cursos", []);
    }

    public function getCurso(int $id): ?Curso
    {
        return $this->getOne(
            "SELECT * FROM cursos WHERE id = :id",
            ['id' => $id]
        ) ?? new Curso();
    }

    public function eliminarCurso(int $id): bool
    {
        return $this->execute(
            "DELETE FROM cursos WHERE id = :id",
            ['id' => $id]
        );
    }

    public function getAniosArray(): array
    {
        $pdo = $this->conectar();
        $stmt = $pdo->query("SELECT DISTINCT anio FROM cursos ORDER BY anio");
        
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    public function getDivisionesArray(): array
    {
        $pdo = $this->conectar();
        $stmt = $pdo->query("SELECT DISTINCT division FROM cursos ORDER BY division");
        
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
}
