<?php

class CategoriaDAL extends DAL
{
    public function insertCategoria($categoria)
    {
        $conexion = $this->conectar();

        $query = sprintf(
            "INSERT INTO categorias(categoria) VALUES ('%s')",
            $categoria->getCategoria()
        );

        mysqli_query($conexion, $query);
        mysqli_close($conexion);
    }

    public function getCategoriasArray()
    {
        $conexion = $this->conectar();

        $query = "SELECT * FROM categorias";
        $resultado = mysqli_query($conexion, $query);

        $categorias = [];

        while ($columna = mysqli_fetch_array($resultado)) {
            $categoria = new Categoria($columna['id'], $columna['categoria']);
            $categorias[] = $categoria;
        }

        mysqli_close($conexion);
        return $categorias;
    }

    public function getCategoria($id)
    {
        $conexion = $this->conectar();

        if (is_int($id)) {
            $query = sprintf("SELECT * FROM categorias WHERE id = '%s'", $id);
        } else {
            $query = sprintf("SELECT * FROM categorias WHERE categoria = '%s'", $id);
        }

        $resultado = mysqli_query($conexion, $query);
        $resultado = mysqli_fetch_array($resultado);
        mysqli_close($conexion);

        $categoria = new Categoria($resultado['id'], $resultado['categoria']);
        return $categoria;
    }

    public function eliminarCategoria($id)
    {
        $conexion = $this->conectar();

        $query = sprintf("DELETE FROM categorias WHERE id = '%s'", $id);
        mysqli_query($conexion, $query);
        mysqli_close($conexion);
    }

    public function updateCategoria($categoria)
    {
        $conexion = $this->conectar();

        $query = sprintf(
            "UPDATE categorias SET categoria = '%s' WHERE id = '%s'",
            $categoria->getCategoria(),
            $categoria->getId()
        );

        mysqli_query($conexion, $query);
        mysqli_close($conexion);
    }
}
