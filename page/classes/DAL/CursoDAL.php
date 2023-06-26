<?php

require_once("DAL.php");

class CursoDAL extends DAL
{
    public function insertCurso($curso)
    {
        $conexion = $this->conectar();

        $query = sprintf(
            "INSERT INTO cursos(anio, division) VALUES ('%s','%s')",
            $curso->getAnio(),
            $curso->getDivision()
        );

        mysqli_query($conexion, $query);
        mysqli_close($conexion);
    }

    public function getCursosArray()
    {
        $conexion = $this->conectar();

        $query = sprintf("SELECT * FROM cursos");
        $resultado = mysqli_query($conexion, $query);

        $cursos = [];

        while ($columna = mysqli_fetch_array($resultado)) {
            $curso = new Curso($columna['anio'], $columna['division'], $columna['id']);
            $cursos[] = $curso;
        }

        mysqli_close($conexion);

        return $cursos;
    }

    public function getCurso($id)
    {
        $conexion = parent::conectar();

        $query = sprintf(
            "SELECT * FROM cursos WHERE id = '%s'",
            $id
        );

        $resultado = mysqli_query($conexion, $query);
        $resultado = mysqli_fetch_array($resultado);

        mysqli_close($conexion);

        if (isset($resultado['id'])) {
            $curso = new Curso($resultado['anio'], $resultado['division'], $resultado['id']);
        } else {
            $curso = new Curso();
        }

        return $curso;
    }

    public function eliminarCurso($id)
    {
    }
}
