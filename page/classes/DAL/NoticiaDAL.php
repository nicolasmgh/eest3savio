<?php

require_once("DAL.php");

class NoticiaDAL extends DAL
{
    public function insertNoticia($noticia)
    {
        $conexion = $this->conectar();

        $query = sprintf(
            "INSERT INTO noticias(titulo, idCategoria, portada, contenido, fecha, hora, idAutor) VALUES ('%s', '%s', '%s', '%s', '%s', '%s', '%s')",
            $noticia->getTitulo(),
            $noticia->getCategoria()->getId(),
            $noticia->getPortada(),
            $noticia->getContenido(),
            date_format($noticia->getFecha(), 'd-m-Y'),
            date_format($noticia->getHora(), 'H:i:s'),
            $noticia->getIdAutor()
        );

        mysqli_query($conexion, $query);
        mysqli_close($conexion);
    }

    public function getNoticiasArray(int $limite = 20, int $idAutor = 0)
    {
        $conexion = $this->conectar();

        if ($idAutor != 0) {
            $query = sprintf(
                "SELECT * FROM noticias WHERE idAutor='%s' ORDER BY id DESC LIMIT %s",
                $idAutor,
                $limite
            );
        } else {
            $query = sprintf(
                "SELECT * FROM noticias ORDER BY id DESC LIMIT %s",
                $limite
            );
        }

        $resultado = mysqli_query($conexion, $query);

        $noticias = [];

        $categoriaDAL = new CategoriaDAL();

        while ($columna = mysqli_fetch_array($resultado)) {
            $categoria = $categoriaDAL->getCategoria(intval($columna['idCategoria']));
            $noticia = new Noticia($columna['id'], $columna['titulo'], $categoria, $columna['portada'], $columna['contenido'], new DateTime($columna['fecha']), new DateTime($columna['hora']), $columna['idAutor']);
            $noticias[] = $noticia;
        }

        return $noticias;
    }

    public function getNoticia($id)
    {
        $conexion = parent::conectar();

        $query = sprintf(
            "SELECT * FROM noticias WHERE id = '%s'",
            $id
        );

        $resultado = mysqli_query($conexion, $query);
        $resultado = mysqli_fetch_array($resultado);
        mysqli_close($conexion);

        if (empty($resultado)) {
            $mensaje = "ERROR: no se encontró el recurso solicitado.";
            return $mensaje;
        };

        $categoriaDAL = new CategoriaDAL();
        $categoria = $categoriaDAL->getCategoria(intval($resultado['idCategoria']));

        $noticia = new Noticia($resultado['id'], $resultado['titulo'], $categoria, $resultado['portada'], $resultado['contenido'], new DateTime($resultado['fecha']), new DateTime($resultado['hora']), $resultado['idAutor']);

        return $noticia;
    }

    public function eliminarNoticia($id)
    {
        $conexion = $this->conectar();

        $query = sprintf(
            "DELETE FROM noticias WHERE id = '%s'",
            $id
        );

        mysqli_query($conexion, $query);
        mysqli_close($conexion);
    }

    public function updateNoticia($noticia)
    {
        $conexion = $this->conectar();

        $query = (sprintf(
            "UPDATE noticias SET titulo = '%s', idCategoria = '%s', fecha = '%s', hora = '%s', contenido = '%s' WHERE id = '%s'",
            $noticia->getTitulo(),
            $noticia->getCategoria()->getId(),
            date_format($noticia->getFecha(), 'd-m-Y'),
            date_format($noticia->getHora(), 'H:i:s'),
            $noticia->getContenido(),
            $noticia->getId()
        ));

        mysqli_query($conexion, $query);

        if ($noticia->getPortada() != '') {
            $query = sprintf(
                "UPDATE noticias SET portada = '%s' WHERE id = '%s'",
                $noticia->getPortada(),
                $noticia->getId()
            );

            mysqli_query($conexion, $query);
        }

        mysqli_close($conexion);
    }
}
