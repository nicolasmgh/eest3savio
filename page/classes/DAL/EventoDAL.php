<?php

require_once("DAL.php");

class EventoDAL extends DAL
{
    public function insertEvento($evento)
    {
        $conexion = $this->conectar();

        $query = sprintf(
            "INSERT INTO eventos(titulo, fecha, portada, contenido, idAutor) VALUES ('%s', '%s', '%s', '%s', '%s')",
            $evento->getTitulo(),
            date_format($evento->getFecha(), 'd-m-Y'),
            $evento->getPortada(),
            $evento->getContenido(),
            $evento->getIdAutor()
        );

        mysqli_query($conexion, $query);
        mysqli_close($conexion);
    }

    public function getEventosArray(int $limite = 20, int $idAutor = 0)
    {
        $conexion = $this->conectar();

        if ($idAutor != 0) {
            $query = sprintf(
                "SELECT * FROM eventos WHERE idAutor='%s' ORDER BY id DESC LIMIT %s",
                $idAutor,
                $limite
            );
        } else {
            $query = sprintf(
                "SELECT * FROM eventos ORDER BY id DESC LIMIT %s",
                $limite
            );
        }

        $resultado = mysqli_query($conexion, $query);

        $eventos = [];

        while ($columna = mysqli_fetch_array($resultado)) {
            $evento = new Evento($columna['id'], $columna['titulo'], new DateTime($columna['fecha']), $columna['portada'], $columna['contenido'], $columna['idAutor']);
            $eventos[] = $evento;
        }

        return $eventos;
    }

    public function getEvento($id)
    {
        $conexion = parent::conectar();

        $query = sprintf(
            "SELECT * FROM eventos WHERE id = '%s'",
            $id
        );

        $resultado = mysqli_query($conexion, $query);
        $resultado = mysqli_fetch_array($resultado);
        mysqli_close($conexion);

        if (empty($resultado)) {
            $mensaje = "ERROR: no se encontró el recurso solicitado.";
            return $mensaje;
        };

        $evento = new Evento($resultado['id'], $resultado['titulo'], new DateTime($resultado['fecha']), $resultado['portada'], $resultado['contenido'], $resultado['idAutor']);
        return $evento;
    }

    public function eliminarEvento($id)
    {
        $conexion = $this->conectar();

        $query = sprintf(
            "DELETE FROM eventos WHERE id = '%s'",
            $id
        );

        mysqli_query($conexion, $query);
        mysqli_close($conexion);
    }

    public function updateEvento($evento)
    {
        $conexion = $this->conectar();

        $query = (sprintf(
            "UPDATE eventos SET titulo = '%s', fecha = '%s', contenido = '%s' WHERE id = '%s'",
            $evento->getTitulo(),
            date_format($evento->getFecha(), 'd-m-Y'),
            $evento->getContenido(),
            $evento->getId()
        ));

        mysqli_query($conexion, $query);

        if ($evento->getPortada() != '') {
            echo "luis muguel";
            $query = sprintf(
                "UPDATE eventos SET portada = '%s' WHERE id = '%s'",
                $evento->getPortada(),
                $evento->getId()
            );

            mysqli_query($conexion, $query);
        }

        mysqli_close($conexion);
    }
}
